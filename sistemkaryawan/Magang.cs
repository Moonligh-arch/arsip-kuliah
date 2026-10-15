using System;

namespace SistemKaryawan
{
    public class Magang : Kontrak
    {
        public Magang(string nama, double gaji, int durasi)
            : base(nama, gaji, durasi)
        {
        }

        public void Belajar()
        {
            Console.WriteLine(
                Nama + " sedang belajar melalui program magang."
            );
        }

        public override void Kerja()
        {
            Console.WriteLine(
                Nama + " sedang menjalani pekerjaan magang."
            );
        }
    }
}