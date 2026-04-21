<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BajuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
            \App\Models\Baju::insert([
                ['nama_baju'=>'Kaos Polos','merk'=>'Uniqlo','harga'=>150000,'stok'=>50,'kategori'=>'Atasan','created_at'=>now(),'updated_at'=>now()],
                ['nama_baju'=>'Jaket Denim','merk'=>'Levis','harga'=>850000,'stok'=>15,'kategori'=>'Outer','created_at'=>now(),'updated_at'=>now()],
                ['nama_baju'=>'Kemeja Flanel','merk'=>'HM','harga'=>350000,'stok'=>30,'kategori'=>'Atasan','created_at'=>now(),'updated_at'=>now()],
                ['nama_baju'=>'Hoodie Black','merk'=>'Pull&Bear','harga'=>499000,'stok'=>20,'kategori'=>'Outer','created_at'=>now(),'updated_at'=>now()],
                ['nama_baju'=>'Chino Pants','merk'=>'Dockers','harga'=>650000,'stok'=>25,'kategori'=>'Bawahan','created_at'=>now(),'updated_at'=>now()],
                ['nama_baju'=>'Batik Tulis','merk'=>'Danar Hadi','harga'=>1200000,'stok'=>10,'kategori'=>'Formal','created_at'=>now(),'updated_at'=>now()],
                ['nama_baju'=>'Polo Sport','merk'=>'Lacoste','harga'=>950000,'stok'=>40,'kategori'=>'Atasan','created_at'=>now(),'updated_at'=>now()],
                ['nama_baju'=>'Sweater Knit','merk'=>'Zara','harga'=>550000,'stok'=>18,'kategori'=>'Outer','created_at'=>now(),'updated_at'=>now()],
                ['nama_baju'=>'Jeans 501','merk'=>'Levis','harga'=>1100000,'stok'=>12,'kategori'=>'Bawahan','created_at'=>now(),'updated_at'=>now()],
                ['nama_baju'=>'Graphic Tee','merk'=>'Cosmic','harga'=>175000,'stok'=>60,'kategori'=>'Atasan','created_at'=>now(),'updated_at'=>now()],
            ]);
    }
}