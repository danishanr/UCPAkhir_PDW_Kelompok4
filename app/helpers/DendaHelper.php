<?php
class DendaHelper {
    public static function hitungDenda(string $tglJatuhTempo, string $tglKembali, int $dendaPerHari = DENDA_PER_HARI): int {
        $jatuhTempo = new DateTime($tglJatuhTempo);
        $kembali    = new DateTime($tglKembali);

        if ($kembali <= $jatuhTempo) {
            return 0;
        }

        $selisih = $jatuhTempo->diff($kembali);
        return $selisih->days * $dendaPerHari;
    }

    public static function updateStatusTerlambat(): void {
        $db   = Database::getInstance()->getConnection();
        $today = date('Y-m-d');
        $sql  = "UPDATE peminjaman SET status = 'terlambat'
                 WHERE status = 'dipinjam'
                 AND tgl_jatuh_tempo < :today";
        $stmt = $db->prepare($sql);
        $stmt->execute([':today' => $today]);
    }

    public static function formatRupiah(int $amount): string {
        return 'Rp ' . number_format($amount, 0, ',', '.');
    }

    public static function isTerlambat(string $tglJatuhTempo): bool {
        return new DateTime() > new DateTime($tglJatuhTempo);
    }
}
