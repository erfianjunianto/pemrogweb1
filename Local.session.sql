

SELECT jadwal.*, dosen.*, mata_kuliah.* FROM
jadwal, dosen, mata_kuliah WHERE
jadwal.id_dosen=dosen.id AND
jadwal.id_mk=mata_kuliah.id;