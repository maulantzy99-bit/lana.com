<?php 
// team.php

$team_members = [
    [
        'nama' => 'Ahmad Maulana', 
        'jabatan' => 'Pembuat Dunia', 
        'deskripsi' => 'Alhamdlilah.',
        'foto' => 'team_image/ahmad.jpg' 
    ],
    [
        'nama' => 'Akhid Satria Dio', 
        'jabatan' => 'Presiden', 
        'deskripsi' => 'hidup susah matipun susah.',
        'foto' => 'team_image/akhid.jpg' 
    ],
    [
        'nama' => 'Ryan AditiA', 
        'jabatan' => 'Adiknya Presiden', 
        'deskripsi' => 'manut.',
        'foto' => 'team_image/ryan.jpg'
    ]
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tim Pengembang - MikroHub Semarang</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>

    <?php include 'includes/header.php'; ?>

    <main class="umkm-main-content">
        <section class="content-section team-page-section">
            <h2>Tim Pengembang MikroHub</h2>
            <p class="tagline">Dedikasi mahasiswa Semarang untuk mendukung pertumbuhan UMKM lokal.</p>
            
            <div class="team-card-grid">
                <?php foreach ($team_members as $member): ?>
                    <div class="team-member-card">
                        <div class="member-photo" style="background-image: url('<?php echo $member['foto']; ?>');">
                            </div>
                        <h3><?php echo $member['nama']; ?></h3>
                        <p class="member-title"><?php echo $member['jabatan']; ?></p>
                        <p class="member-desc"><?php echo $member['deskripsi']; ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    </main>

    <?php include 'includes/footer.php'; ?>
</body>
</html>