<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Wisma;
class DatabaseSeeder extends Seeder {
 public function run(): void {
  User::firstOrCreate(['email'=>'admin@wismapku.test'],['name'=>'Administrator WISMAPKU','password'=>'password','role'=>'admin','phone'=>'081200000001']);
  $vendor=User::firstOrCreate(['email'=>'vendor@wismapku.test'],['name'=>'Vendor Demo','password'=>'password','role'=>'vendor','phone'=>'081200000002']);
  User::firstOrCreate(['email'=>'user@wismapku.test'],['name'=>'Pelanggan Demo','password'=>'password','role'=>'user','phone'=>'081200000003']);
  $wisma=Wisma::firstOrCreate(['user_id'=>$vendor->id],['name'=>'Wisma Demo Sudirman','slug'=>'wisma-demo-sudirman','address'=>'Jl. Jenderal Sudirman No. 120, Pekanbaru','street'=>'Jl. Jenderal Sudirman','description'=>'Wisma contoh untuk mencoba alur pencarian dan pemesanan WISMAPKU.','phone'=>'6281200000002','latitude'=>0.5176000,'longitude'=>101.4460000,'ktp_path'=>'demo/ktp-demo.pdf','izin_path'=>'demo/izin-demo.pdf','status'=>'approved','is_active'=>true,'facilities'=>['WiFi','AC','Parkir']]);
  $wisma->roomTypes()->firstOrCreate(['name'=>'Standar'],['price'=>175000,'stock'=>5,'capacity'=>2,'facilities'=>'AC, WiFi','description'=>'Kamar standar untuk dua orang.']);
  $wisma->roomTypes()->firstOrCreate(['name'=>'Deluxe'],['price'=>275000,'stock'=>3,'capacity'=>3,'facilities'=>'AC, WiFi, TV','description'=>'Kamar lebih luas dengan fasilitas tambahan.']);
 }
}
