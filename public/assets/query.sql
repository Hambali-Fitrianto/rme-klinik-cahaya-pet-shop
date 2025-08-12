-- vhasil_asessment_segmen
SELECT pengamat_penilaian.penilaian_id,
    pengamat_penilaian_kompetensi_segmen.item_kompetensi_id,
    item_kompetensi.no_urut AS no_urut_kompetensi,
    pengamat_penilaian_kompetensi_segmen.segmen_id,
    segmen.nama_segmen,
    sum(
        pengamat_penilaian_kompetensi_segmen.sub_nilai_true
    ) AS total_true_pengamat_segmen,
    segmen.pembagi,
    round(
        (
            sum(
                pengamat_penilaian_kompetensi_segmen.sub_nilai_true
            ) / segmen.pembagi * 1.00::double precision
        )::numeric,
        3
    ) AS hasil_pengamat_segmen,
    CASE
        WHEN round(
            (
                sum(
                    pengamat_penilaian_kompetensi_segmen.sub_nilai_true
                ) / segmen.pembagi * 1.00::double precision
            )::numeric,
            3
        ) >= 0.800 THEN 'LULUS'::text
        ELSE 'GAGAL'::text
    END AS status
FROM pengamat_penilaian_kompetensi_segmen
    JOIN pengamat_penilaian ON pengamat_penilaian_kompetensi_segmen.pengamat_penilaian_id = pengamat_penilaian.id_pengamat_penilaian
    JOIN item_kompetensi ON pengamat_penilaian_kompetensi_segmen.item_kompetensi_id = item_kompetensi.id_item_kompetensi
    JOIN segmen ON pengamat_penilaian_kompetensi_segmen.segmen_id = segmen.id_segmen
GROUP BY pengamat_penilaian.penilaian_id,
    pengamat_penilaian_kompetensi_segmen.item_kompetensi_id,
    item_kompetensi.no_urut,
    pengamat_penilaian_kompetensi_segmen.segmen_id,
    segmen.nama_segmen,
    segmen.pembagi
ORDER BY item_kompetensi.no_urut,
    pengamat_penilaian_kompetensi_segmen.segmen_id
-- =======================================================================================================================================================
-- vlaporan_jumlah_kecakapan_kader
 WITH base_query AS (
         SELECT kader.puskesmas_id,
            date_part('Year'::text, p1.tanggal) AS tahun,
            count(p1.kader_id) AS jumlah_kader
           FROM penilaian p1
             LEFT JOIN kader ON p1.kader_id = kader.id_kader
          WHERE p1.keterangan::text !~~ '%TIDAK LULUS%'::text OR p1.keterangan::text !~~ '%MENUNGGU HASIL%'::text
          GROUP BY kader.puskesmas_id, (date_part('Year'::text, p1.tanggal))
        )
 SELECT bq.puskesmas_id,
    bq.tahun,
    bq.jumlah_kader,
    ( SELECT count(p2.keterangan) AS count
           FROM penilaian p2
          WHERE p2.keterangan::text ~~ '%PURWA%'::text AND date_part('Year'::text, p2.tanggal) = bq.tahun) AS jumlah_purwa,
    ( SELECT count(p2.keterangan) AS count
           FROM penilaian p2
          WHERE p2.keterangan::text ~~ '%MADYA%'::text AND date_part('Year'::text, p2.tanggal) = bq.tahun) AS jumlah_madya,
    ( SELECT count(p2.keterangan) AS count
           FROM penilaian p2
          WHERE p2.keterangan::text ~~ '%UTAMA%'::text AND date_part('Year'::text, p2.tanggal) = bq.tahun) AS jumlah_utama
   FROM base_query bq
