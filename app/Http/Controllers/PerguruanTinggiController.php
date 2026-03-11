<?php

namespace App\Http\Controllers;

use App\Models\PergururanTinggi as PerguruanTinggi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Symfony\Component\DomCrawler\Crawler;

class PerguruanTinggiController extends Controller
{
    public function index()
    {
        return view('perguruan-tinggi.index');
    }

    public function getData () {
        $perguruanTinggi = PerguruanTinggi::query()->orderBy('nama_pt', 'asc');

        return datatables()->of($perguruanTinggi)
            ->addIndexColumn()
            ->make(true);
    }

    public function sync () {
        try {
            $url = 'https://direktori.lldikti4.id/perguruantinggi/listsatuanpendidikan';
            
            // Fetch HTML from website
            $response = Http::timeout(60)->get($url);
            
            if (!$response->successful()) {
                return redirect()->back()->with('error', 'Gagal mengambil data dari sumber eksternal. Status Code: ' . $response->status());
            }

            $html = $response->body();
            $crawler = new Crawler($html);
            
            $count = 0;
            $updated = 0;
            $created = 0;

            // Find all table rows in the data table
            $crawler->filter('table.table tr')->each(function (Crawler $node) use (&$count, &$updated, &$created) {
                try {
                    $cells = $node->filter('td');
                    
                    // Skip if not enough cells
                    if ($cells->count() < 9) {
                        return;
                    }

                    // Get text from each cell
                    $no = trim($cells->eq(0)->text(''));
                    $kode = trim($cells->eq(1)->text(''));
                    
                    // Extract name from link or plain text
                    $namaCell = $cells->eq(2);
                    $nama = $namaCell->filter('a')->count() > 0 
                        ? trim($namaCell->filter('a')->text(''))
                        : trim($namaCell->text(''));
                    
                    $apt = trim($cells->eq(3)->text(''));
                    $alamat = trim($cells->eq(4)->text(''));
                    $jenis = trim($cells->eq(5)->text(''));
                    $jumlahPS = trim($cells->eq(6)->text(''));
                    $domisili = trim($cells->eq(7)->text(''));
                    $provinsi = trim($cells->eq(8)->text(''));

                    // Skip invalid rows (headers, empty rows, summary rows)
                    if (empty($kode) || !is_numeric($no) || $kode === 'KODE' || 
                        stripos($nama, 'Total') !== false || $node->filter('.alert')->count() > 0) {
                        return;
                    }

                    // Parse jumlah program studi
                    $jumlahProgramStudi = is_numeric($jumlahPS) ? intval($jumlahPS) : 0;

                    // Create or update record
                    $perguruanTinggi = PerguruanTinggi::updateOrCreate(
                        ['kode_pt' => $kode],
                        [
                            'nama_pt' => $nama,
                            'apt' => $apt === '-' ? null : $apt,
                            'alamat_pt' => empty($alamat) ? null : $alamat,
                            'jenis_pt' => $jenis,
                            'jumlah_program_studi' => $jumlahProgramStudi,
                            'domisili' => $domisili,
                            'provinsi' => $provinsi,
                        ]
                    );

                    if ($perguruanTinggi->wasRecentlyCreated) {
                        $created++;
                    } else {
                        $updated++;
                    }
                    
                    $count++;
                } catch (\Exception $e) {
                    Log::error('Error processing row: ' . $e->getMessage());
                }
            });

            return redirect()->back()->with('success', "Data berhasil disinkronisasi. Total: {$count} data (Baru: {$created}, Diperbarui: {$updated})");
            
            // response()->json([
            //     'success' => true,
            //     'message' => "Data berhasil disinkronisasi. Total: {$count} data (Baru: {$created}, Diperbarui: {$updated})"
            // ]);

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function syncFromJson () {
        // Backup method: sync from JSON file if web scraping fails
        try {
            $jsonData = Storage::get('public/data/perguruan-tinggi.json');
            $perguruanTinggiData = json_decode($jsonData, true);

            $count = 0;
            foreach ($perguruanTinggiData as $data) {
                PerguruanTinggi::updateOrCreate(
                    ['kode_pt' => $data['kode_pt']],
                    [
                        'nama_pt' => $data['nama_pt'],
                        'apt' => $data['apt'],
                        'alamat_pt' => $data['alamat_pt'],
                        'jenis_pt' => $data['jenis_pt'],
                        'jumlah_program_studi' => $data['jumlah_program_studi'],
                        'domisili' => $data['domisili'],
                        'provinsi' => $data['provinsi'],
                    ]
                );
                $count++;
            }

            return response()->json([
                'success' => true,
                'message' => "Data berhasil disinkronisasi dari JSON. Total: {$count} data"
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal membaca file JSON: ' . $e->getMessage()
            ], 500);
        }
    }
}
