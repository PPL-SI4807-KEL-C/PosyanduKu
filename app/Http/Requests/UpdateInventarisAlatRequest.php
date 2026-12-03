<?php

namespace App\Http\Requests;

/**
 * Validasi ubah alat inventaris (PBI-03, PSKC-3): aturan sama dengan tambah alat,
 * termasuk perubahan kondisi dan tanggal kalibrasi.
 */
class UpdateInventarisAlatRequest extends StoreInventarisAlatRequest {}
