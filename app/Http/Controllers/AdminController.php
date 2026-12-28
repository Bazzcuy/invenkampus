<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Loan;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_users' => User::count(),
            'available_items' => Item::where('status', 'tersedia')->count(),
            'active_loans' => Loan::whereIn('status', ['disetujui', 'dipinjam'])->count(),
            'pending_loans' => Loan::where('status', 'reserved')->count(),
            'recent_users' => User::latest()->limit(5)->get(['id', 'name', 'email', 'created_at']),
            'recent_loans' => Loan::with(['user', 'item'])->latest()->limit(5)->get(),
        ];

        return view('admin.dashboard', ['stats' => $stats]);
    }

    public function items()
    {
        return view('admin.items', ['items' => Item::latest()->get()]);
    }

    public function storeItem(Request $r)
    {
        $this->saveItem($r, new Item());

        return back()->with('success', 'Barang ditambahkan.');
    }

    public function updateItem(Request $r, Item $item)
    {
        $this->saveItem($r, $item);

        return back()->with('success', 'Barang diperbarui.');
    }

    private function saveItem(Request $r, Item $item)
    {
        $d = $r->validate([
            'kode_barang' => ['required', 'string', 'max:50', \Illuminate\Validation\Rule::unique('items', 'code')->ignore($item->id)],
            'nama' => 'required|max:150',
            'jenis' => 'required|max:100',
            'tipe' => 'nullable|max:100',
            'deskripsi' => 'nullable|max:2000',
            'kondisi' => 'nullable|max:50',
            'status' => 'nullable|in:tersedia,dipinjam,rusak,maintenance',
            'jumlah' => 'nullable|integer|min:0|max:100000',
            'image' => 'nullable|image|mimes:jpeg,png,webp,gif|max:5120',
        ]);

        $jumlah = max(0, (int) ($d['jumlah'] ?? 1));
        $gambar = $item->image;
        if ($r->hasFile('image')) {
            $file = $r->file('image');
            $filename = time().'_'.uniqid().'.'.$file->extension();
            if (config('filesystems.upload_disk') === 's3') {
                $path = $file->storeAs('barang', $filename, 's3');
                $gambar = \Illuminate\Support\Facades\Storage::disk('s3')->url($path);
            } else {
                $file->move(public_path('foto'), $filename);
                $gambar = '/foto/'.$filename;
            }
        }

        $item->fill([
            'code' => $d['kode_barang'],
            'name' => $d['nama'],
            'category' => $d['jenis'],
            'type' => $d['tipe'] ?? null,
            'description' => $d['deskripsi'] ?? null,
            'condition' => $d['kondisi'] ?? 'Baik',
            'status' => $d['status'] ?? 'tersedia',
            'quantity' => $jumlah,
            'image' => $gambar,
        ])->save();
    }

    public function destroyItem(Item $item)
    {
        if ($item->loans()->exists()) {
            return back()->with('error', 'Tidak dapat menghapus barang yang memiliki riwayat peminjaman! Ubah statusnya menjadi "Maintenance" jika tidak lagi digunakan.');
        }
        $item->delete();

        return back()->with('success', 'Barang dihapus.');
    }

    public function loans(Request $r)
    {
        $query = Loan::with(['user', 'item'])->latest();
        if ($r->filled('status')) {
            $query->where('status', $r->input('status'));
        }

        return view('admin.loans', ['loans' => $query->get(), 'filterStatus' => $r->input('status', '')]);
    }

    public function approveLoan(Loan $loan)
    {
        if ($loan->status !== 'reserved') {
            return back()->with('error', 'Hanya pesanan berstatus menunggu persetujuan yang dapat disetujui!');
        }

        $loan->update(['status' => 'disetujui']);

        Notification::create([
            'user_id' => $loan->user_id,
            'title' => 'Reservasi Disetujui',
            'message' => "Reservasi {$loan->item->name} telah disetujui admin. Silakan ambil barang paling lambat {$loan->pickup_deadline->translatedFormat('d/m/Y H:i')}.",
            'type' => 'sukses',
        ]);

        return back()->with('success', 'Reservasi disetujui.');
    }

    public function rejectLoan(Request $r, Loan $loan)
    {
        if ($loan->status !== 'reserved') {
            return back()->with('error', 'Hanya pesanan berstatus menunggu persetujuan yang dapat ditolak!');
        }

        $d = $r->validate(['catatan' => 'nullable|string|max:500']);
        $catatan = $d['catatan'] ?: 'Ditolak oleh admin';
        $loan->update(['status' => 'ditolak', 'admin_note' => $catatan]);

        Notification::create([
            'user_id' => $loan->user_id,
            'title' => 'Reservasi Ditolak',
            'message' => "Reservasi {$loan->item->name} ditolak oleh admin. Alasan: {$catatan}",
            'type' => 'ditolak',
        ]);

        return back()->with('success', 'Reservasi ditolak.');
    }

    public function returnLoan(Loan $loan)
    {
        if ($loan->status !== 'dipinjam') {
            return back()->with('error', 'Barang yang dapat dikembalikan manual oleh admin hanya yang berstatus dipinjam!');
        }

        $loan->update(['status' => 'dikembalikan', 'returned_at' => today()]);

        Notification::create([
            'user_id' => $loan->user_id,
            'title' => 'Barang Dikembalikan',
            'message' => "{$loan->item->name} telah berhasil dikembalikan. Terima kasih!",
            'type' => 'sukses',
        ]);

        return back()->with('success', 'Peminjaman ditandai selesai.');
    }

    public function users()
    {
        return view('admin.users', ['users' => User::latest()->get(['id', 'name', 'email', 'phone', 'created_at'])]);
    }

    public function storeUser(Request $r)
    {
        $d = $r->validate([
            'nama' => 'required|max:100',
            'email' => 'required|email|max:255',
            'password' => 'required|min:6',
            'no_hp' => 'nullable|max:20',
        ]);

        if (User::where('email', $d['email'])->exists()) {
            return back()->withInput()->with('error', 'Email sudah terdaftar');
        }

        User::create([
            'name' => $d['nama'],
            'email' => $d['email'],
            'password' => Hash::make($d['password']),
            'phone' => $d['no_hp'] ?? null,
        ]);

        return back()->with('success', 'User ditambahkan.');
    }

    public function destroyUser(User $user)
    {
        if (Loan::where('user_id', $user->id)->exists()) {
            return back()->with('error', 'Tidak dapat menghapus pengguna yang memiliki riwayat peminjaman!');
        }
        $user->delete();

        return back()->with('success', 'User dihapus.');
    }

    public function reportsIndex(Request $r)
    {
        $query = Loan::with(['user', 'item'])->latest();
        if ($r->filled('status')) {
            $query->where('status', $r->input('status'));
        }

        return view('admin.reports', ['loans' => $query->get(), 'filterStatus' => $r->input('status', '')]);
    }

    public function export(Request $r)
    {
        $query = Loan::with(['user', 'item'])->latest();
        if ($r->filled('status')) {
            $query->where('status', $r->input('status'));
        }
        $loans = $query->get();

        $esc = function ($value) {
            $clean = str_replace('"', '""', (string) $value);
            if (preg_match('/^[=@+\-]/', $clean)) {
                $clean = "'".$clean;
            }

            return '"'.$clean.'"';
        };

        $csv = "ID,Peminjam,Email,Barang,Kode Barang,NIM,Tanggal Pinjam,Tanggal Kembali,Status,Catatan Admin\n";
        foreach ($loans as $l) {
            $csv .= 'PJ-'.str_pad($l->id, 3, '0', STR_PAD_LEFT).',';
            $csv .= $esc($l->borrower_name).',';
            $csv .= $esc($l->user->email).',';
            $csv .= $esc($l->item->name).',';
            $csv .= $esc($l->item->code).',';
            $csv .= $esc($l->nim).',';
            $csv .= $esc($l->borrowed_at->toDateString()).',';
            $csv .= $esc($l->due_at->toDateString()).',';
            $csv .= $esc($l->status).',';
            $csv .= $esc($l->admin_note)."\n";
        }

        $filename = 'laporan_peminjaman_'.now()->format('Y-m-d').'.csv';

        return response($csv, 200, [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }
}
