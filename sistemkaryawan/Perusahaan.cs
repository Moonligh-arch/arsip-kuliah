using System;
using System.Collections.Generic;

namespace SistemKaryawan
{
    public class Perusahaan
    {
        private readonly List<Karyawan> daftarKaryawan =
            new List<Karyawan>();

        public void TambahKaryawan(Karyawan karyawan)
        {
            daftarKaryawan.Add(karyawan);
        }

        public void DaftarKaryawan()
        {
            if (daftarKaryawan.Count == 0)
            {
                Console.WriteLine("Belum ada data karyawan.");
                return;
            }

            for (int i = 0; i < daftarKaryawan.Count; i++)
            {
                Console.WriteLine(
                    "\n--- Karyawan ke-" + (i + 1) + " ---"
                );

                daftarKaryawan[i].InfoKaryawan();
            }
        }
    }
}