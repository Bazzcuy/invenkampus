<?php

namespace App\Console\Commands;

use App\Models\Loan;
use App\Models\Notification;
use Illuminate\Console\Command;

class CancelExpiredReservations extends Command
{
    protected $signature = 'loans:cancel-expired';

    protected $description = 'Batalkan otomatis reservasi yang melewati batas waktu pengambilan';

    public function handle(): int
    {
        $expired = Loan::whereIn('status', ['reserved', 'disetujui'])
            ->where('pickup_deadline', '<', now())
            ->get();

        if ($expired->isEmpty()) {
            $this->info('Tidak ada pesanan yang kadaluarsa.');

            return self::SUCCESS;
        }

        foreach ($expired as $loan) {
            $loan->update([
                'status' => 'dibatalkan_otomatis',
                'admin_note' => 'Dibatalkan oleh sistem karena melewati batas waktu pengambilan (pukul 23:59 hari H).',
            ]);

            Notification::create([
                'user_id' => $loan->user_id,
                'title' => 'Reservasi Otomatis Dibatalkan',
                'message' => "Pesanan peminjaman Anda atas nama {$loan->borrower_name} telah dibatalkan oleh sistem karena barang tidak dipindai / diambil melewati tanggal peminjaman.",
                'type' => 'peringatan',
            ]);
        }

        $this->info("Auto-cancel berhasil dijalankan: {$expired->count()} reservasi dibatalkan.");

        return self::SUCCESS;
    }
}
