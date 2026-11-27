<?php

use CodeIgniter\CLI\CLI;

CLI::error('403 - Akses Ditolak');
CLI::newLine();
CLI::write('Sesi Anda mungkin sudah habis atau permintaan tidak valid.');
CLI::write('Silakan login ulang lalu coba lagi.');
CLI::newLine();
CLI::write($message ?? 'Permintaan tidak dapat diproses.');
