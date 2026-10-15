using SistemKaryawan;
using System;

namespace SistemKaryawan
{
    internal class Program
    {
        static void Main(string[] args)
        {
            Perusahaan perusahaan = new Perusahaan();

            Tetap karyawanTetap =
                new Tetap("Andi", 5500000, 750000);

            Kontrak karyawanKontrak =
                new Kontrak("Budi", 4000000, 12);

            Manager manager =
                new Manager("Citra", 8000000, 1500000);

            Staff staff =
                new Staff("Dewi", 4500000, 500000);

            Magang magang =
                new Magang("Eko", 1500000, 6);

            Freelancer freelancer =
                new Freelancer("Fina", 6000000, 3);


            perusahaan.TambahKaryawan(karyawanTetap);
            perusahaan.TambahKaryawan(karyawanKontrak);
            perusahaan.TambahKaryawan(manager);
            perusahaan.TambahKaryawan(staff);
            perusahaan.TambahKaryawan(magang);
            perusahaan.TambahKaryawan(freelancer);

            Console.WriteLine("Daftar karyawan:");
            perusahaan.DaftarKaryawan();


            Console.WriteLine("\nSoal 1:");
            manager.Kerja();
            freelancer.Kerja();


            Console.WriteLine("\nSoal 2:");
            manager.Memimpin();


            Console.WriteLine("\nSoal 3:");
            manager.InfoKaryawan();


            Console.WriteLine("\nSoal 4:");
            magang.Belajar();


            Console.WriteLine("\nMethod lainnya:");
            staff.KerjakanTugas();
            freelancer.AmbilProyek();

            Console.WriteLine(
                "Gaji total Andi: Rp" +
                karyawanTetap.HitungGajiTotal().ToString("N0")
            );

            karyawanKontrak.CekKontrak();


            Console.WriteLine("\nSoal 5:");
            Karyawan karyawanPolimorfik = staff;
            karyawanPolimorfik.Kerja();


            Console.WriteLine("\nSoal 6:");
            Console.WriteLine(
                "Inheritance membuat class mewarisi anggota induk."
            );
            Console.WriteLine(
                "Override membuat perilaku Kerja() bisa berbeda."
            );
            Console.WriteLine(
                "Polymorphism memungkinkan objek Staff menjalankan " +
                "Kerja() melalui variabel Karyawan."
            );

            Console.WriteLine("\nProgram selesai.");
        }
    }
}