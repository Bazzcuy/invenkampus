<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Loan;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class LoanController extends Controller
{
    private function user(Request $r): User
    {
        return User::findOrFail($r->session()->get('user_id'));
    }

    public function create(Request $r, Item $item)
    {
        $u = $this->user($r);

        return view('loan', ['item' => $item, 'user' => $u]);
    }

    public function store(Request $r, Item $item)
    {
        $d = $r->validate([
            'nim' => 'required|max:30',
            'nik' => 'nullable|max:30',
            'nama_peminjam' => 'required|max:100',
            'fakultas' => 'nullable|max:100',
            'prodi' => 'nullable|max:100',
            'alamat' => 'nullable|max:500',
            'ttl' => 'nullable|max:100',
            'jenis_kelamin' => 'nullable|in:Laki-laki,Perempuan',
            'no_hp' => 'nullable|max:20',
            'tanggal_pinjam' => 'required|date|after_or_equal:today',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
        ]);

        if ($item->status !== 'tersedia') {
            return back()->withInput()->with('error', 'Barang tidak tersedia');
        }

        $overlapping = Loan::where('item_id', $item->id)
            ->whereIn('status', ['reserved', 'pending', 'disetujui', 'dipinjam'])
            ->whereDate('borrowed_at', '<=', $d['tanggal_kembali'])
            ->whereDate('due_at', '>=', $d['tanggal_pinjam'])
            ->count();

        if ($overlapping >= $item->quantity) {
            return back()->withInput()->with('error', 'Stok barang pada rentang tanggal tersebut sudah habis dibooking');
        }

        $u = $this->user($r);
        $batasWaktuAmbil = Carbon::parse($d['tanggal_pinjam'])->endOfDay();

        $loan = Loan::create([
            'user_id' => $u->id,
            'item_id' => $item->id,
            'nim' => $d['nim'],
            'nik' => $d['nik'] ?? null,
            'borrower_name' => $d['nama_peminjam'],
            'faculty' => $d['fakultas'] ?? null,
            'study_program' => $d['prodi'] ?? null,
            'address' => $d['alamat'] ?? null,
            'birth_place_date' => $d['ttl'] ?? null,
            'gender' => $d['jenis_kelamin'] ?? null,
            'phone' => $d['no_hp'] ?? null,
            'borrowed_at' => $d['tanggal_pinjam'],
            'due_at' => $d['tanggal_kembali'],
            'pickup_deadline' => $batasWaktuAmbil,
            'status' => 'reserved',
        ]);

        Notification::create([
            'user_id' => $u->id,
            'title' => 'Reservasi Menunggu Persetujuan',
            'message' => "Reservasi {$item->name} Anda sedang menunggu persetujuan admin. Anda akan diberitahu setelah disetujui.",
            'type' => 'info',
        ]);

        return redirect()->route('konfirmasi', ['nama_barang' => $item->name]);
    }

    public function profile(Request $r)
    {
        $u = $this->user($r);
        $loans = Loan::where('user_id', $u->id)->get();
        $stats = [
            'unread' => Notification::where('user_id', $u->id)->where('is_read', false)->count(),
            'active' => $loans->whereIn('status', ['disetujui', 'dipinjam'])->count(),
        ];
        $overdueLoans = $loans->filter(fn ($l) => in_array($l->status, ['disetujui', 'dipinjam']) && $l->due_at->isPast())
            ->map(fn ($l) => $l->load('item'));

        return view('profile', ['user' => $u, 'stats' => $stats, 'overdueLoans' => $overdueLoans]);
    }

    public function editProfileForm(Request $r)
    {
        return view('profile-edit', ['user' => $this->user($r)]);
    }

    public function updateProfile(Request $r)
    {
        $u = $this->user($r);

        $exists = User::where('email', $r->input('email'))->where('id', '!=', $u->id)->exists();
        if ($exists) {
            return back()->withInput()->with('error', 'Email sudah digunakan oleh akun lain!');
        }

        $d = $r->validate([
            'name' => 'required|max:100',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|max:20',
            'new_password' => 'nullable|min:6',
            'confirm_password' => 'nullable',
        ]);

        if (!empty($d['new_password']) && $d['new_password'] !== $d['confirm_password']) {
            return back()->withInput()->with('error', 'Password Baru dan Konfirmasi Password tidak cocok!');
        }

        $update = ['name' => $d['name'], 'email' => $d['email'], 'phone' => $d['phone'] ?? null];
        if (!empty($d['new_password'])) {
            $update['password'] = Hash::make($d['new_password']);
        }

        $u->update($update);
        $r->session()->put('user_name', $u->name);

        return back()->with('success', 'Profil berhasil diupdate!');
    }

    public function loans(Request $r)
    {
        $loans = Loan::with('item')->where('user_id', $this->user($r)->id)->latest()->get();

        return view('loans', ['loans' => $loans]);
    }

    public function updateLoan(Request $r, Loan $loan)
    {
        abort_unless($loan->user_id === $this->user($r)->id, 403);

        $d = $r->validate([
            'action' => 'required|in:ambil,kembali',
            'foto' => 'required|image|mimes:jpeg,jpg,png,webp|max:5120',
        ]);

        $file = $r->file('foto');

        return DB::transaction(function () use ($d, $loan, $file) {
            $loan->refresh();

            if ($d['action'] === 'ambil') {
                if ($loan->status !== 'disetujui') {
                    return back()->with('error', "Gagal mengambil. Status pesanan saat ini: {$loan->status}");
                }
                $fotoPath = $this->storeBuktiFoto($file);
                $loan->update(['status' => 'dipinjam', 'condition_photo_before' => $fotoPath]);
                Notification::create([
                    'user_id' => $loan->user_id,
                    'title' => 'Barang Diambil',
                    'message' => "Anda telah berhasil mengambil barang {$loan->item->name}. Harap kembalikan barang paling lambat {$loan->due_at->translatedFormat('d/m/Y')}",
                    'type' => 'sukses',
                ]);
            } else {
                if ($loan->status !== 'dipinjam') {
                    return back()->with('error', "Gagal mengembalikan. Barang ini tidak sedang Anda pinjam. Status: {$loan->status}");
                }
                $fotoPath = $this->storeBuktiFoto($file);
                $loan->update(['status' => 'dikembalikan', 'returned_at' => today(), 'condition_photo_after' => $fotoPath]);
                Notification::create([
                    'user_id' => $loan->user_id,
                    'title' => 'Barang Dikembalikan',
                    'message' => "Terima kasih!. Anda telah mengembalikan barang {$loan->item->name}.",
                    'type' => 'sukses',
                ]);
            }

            return back()->with('success', "Proses {$d['action']} barang berhasil dicatat!");
        });
    }

    private function storeBuktiFoto($file): string
    {
        $filename = time().'_'.uniqid().'.'.$file->extension();

        if (config('filesystems.upload_disk') === 's3') {
            $path = $file->storeAs('bukti', $filename, 's3');

            return \Illuminate\Support\Facades\Storage::disk('s3')->url($path);
        }

        $file->move(public_path('foto/bukti'), $filename);

        return '/foto/bukti/'.$filename;
    }

    public function notifications(Request $r)
    {
        $u = $this->user($r);
        $notifications = Notification::where('user_id', $u->id)->latest()->limit(50)->get();

        return view('notifications', ['notifications' => $notifications]);
    }

    public function markNotificationsRead(Request $r)
    {
        Notification::where('user_id', $this->user($r)->id)->update(['is_read' => true]);

        return back();
    }
}
