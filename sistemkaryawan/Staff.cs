using System;

namespace SistemKaryawan
{
    public class Staff : Tetap
    {
        public Staff(string nama, double gaji, double tunjangan)
            : base(nama, gaji, tunjangan)
        {
        }

        public void KerjakanTugas()
        {
            Console.WriteLine(
                Nama + " sedang menyelesaikan tugas staff."
            );
        }

        public override void Kerja()
        {
            Console.WriteLine(
                Nama + " bekerja sebagai staff."
            );
        }
    }
}