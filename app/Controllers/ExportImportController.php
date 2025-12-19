<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

use PhpOffice\PhpSpreadsheet\IOFactory;

use App\Models\ProductModel;
use App\Models\CategoryModel;
use App\Models\TransaksiModel;
use App\Models\DetailTransaksiModel;

class ExportImportController extends BaseController
{
    protected $productModel;
    protected $categoryModel;
    protected $transaksiModel;
    protected $detailModel;

    public function __construct()
    {
        $this->productModel = new ProductModel();
        $this->categoryModel = new CategoryModel();
        $this->transaksiModel = new TransaksiModel();
        $this->detailModel = new DetailTransaksiModel();
    }

    // ============ EXPORT ============
    public function exportProduk()
    {
        $produk = $this->productModel->findAll();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        $sheet->setCellValue('A1', 'ID');
        $sheet->setCellValue('B1', 'Nama Produk');
        $sheet->setCellValue('C1', 'ID Kategori');
        $sheet->setCellValue('D1', 'Harga');

        $row = 2;
        foreach ($produk as $p) {
            $sheet->setCellValue("A$row", $p['id_produk']);
            $sheet->setCellValue("B$row", $p['nama_produk']);
            $sheet->setCellValue("C$row", $p['id_kategori']);
            $sheet->setCellValue("D$row", $p['harga']);
            $row++;
        }

        $filename = 'data-produk.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment;filename=\"$filename\"");
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    public function exportKategori()
    {
        $kategori = $this->categoryModel->findAll();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        $sheet->setCellValue('A1', 'ID');
        $sheet->setCellValue('B1', 'Nama Kategori');

        $row = 2;
        foreach ($kategori as $k) {
            $sheet->setCellValue("A$row", $k['id_kategori']);
            $sheet->setCellValue("B$row", $k['nama_kategori']);
            $row++;
        }

        $filename = 'data-kategori.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment;filename=\"$filename\"");
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    public function exportTransaksi()
    {
        $transaksi = $this->transaksiModel->findAll();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        $sheet->setCellValue('A1', 'ID Transaksi');
        $sheet->setCellValue('B1', 'Tanggal');
        $sheet->setCellValue('C1', 'Total');

        $row = 2;
        foreach ($transaksi as $t) {
            $sheet->setCellValue("A$row", $t['id_transaksi']);
            $sheet->setCellValue("B$row", $t['tanggal']);
            $sheet->setCellValue("C$row", $t['total']);
            $row++;
        }

        $filename = 'data-transaksi.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment;filename=\"$filename\"");
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    // ============ IMPORT ============

    public function importProduk()
    {
        $file = $this->request->getFile('excel_file');

        if ($file && $file->isValid()) {
            $spreadsheet = IOFactory::load($file->getTempName());
            $data = $spreadsheet->getActiveSheet()->toArray(null, true, true, true);

            foreach ($data as $i => $row) {
                if ($i == 1) continue; // Skip header

                $this->productModel->insert([
                    'nama_produk' => $row['B'],
                    'id_kategori' => $row['C'],
                    'harga' => $row['D']
                ]);
            }

            return redirect()->back()->with('alertType', 'success')
                                     ->with('alertTitle', 'Berhasil')
                                     ->with('alertMessage', 'Data produk berhasil diimpor!');
        }

        return redirect()->back()->with('alertType', 'danger')
                                 ->with('alertTitle', 'Gagal')
                                 ->with('alertMessage', 'File tidak valid!');
    }

    public function formUpload()
    {
        return view('export_import/form_upload');
    }
}