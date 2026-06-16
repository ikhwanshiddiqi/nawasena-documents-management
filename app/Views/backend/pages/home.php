<?= $this->extend('backend/layout/pages-layout') ?>
<?= $this->section('content') ?>
<div class="card-box pd-20 height-100-p mb-30">
    <div class="row align-items-center">
        <div class="col-md-4">
            <img src="/backend/vendors/images/banner-img.png" alt="" />
        </div>
        <div class="col-md-8">
            <h4 class="font-20 weight-500 mb-10 text-capitalize">
                Selamat Datang,
                <div class="weight-600 font-30 text-blue"><?= get_user()->name; ?></div>
            </h4>
            <p class="font-18 max-width-600">
                Tetap semangat dalam bekerja!
            </p>
        </div>
    </div>
</div>
<div class="title pb-20">
    <h2 class="h3 mb-0">Statistik</h2>
</div>

<div class="row pb-10">
    <div class="col-xl-3 col-lg-3 col-md-6 mb-20">
        <div class="card-box height-100-p widget-style3">
            <div class="d-flex flex-wrap">
                <div class="widget-data">
                    <div class="weight-700 font-24 text-dark"><?= total_kasus() ?></div>
                    <div class="font-14 text-secondary weight-500">
                        Kasus Terdaftar
                    </div>
                </div>
                <div class="widget-icon">
                    <div class="icon" data-color="#00eccf">
                        <i class="icon-copy dw dw-book"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-lg-3 col-md-6 mb-20">
        <div class="card-box height-100-p widget-style3">
            <div class="d-flex flex-wrap">
                <div class="widget-data">
                    <div class="weight-700 font-24 text-dark"><?= total_kasus_selesai() ?></div>
                    <div class="font-14 text-secondary weight-500">
                        Kasus Selesai
                    </div>
                </div>
                <div class="widget-icon">
                    <div class="icon" data-color="#09cc06">
                        <span class="icon-copy dw dw-hammer-1"></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-lg-3 col-md-6 mb-20">
        <div class="card-box height-100-p widget-style3">
            <div class="d-flex flex-wrap">
                <div class="widget-data">
                    <div class="weight-700 font-24 text-dark"><?= total_kasus_damai() ?></div>
                    <div class="font-14 text-secondary weight-500">
                        Kasus Damai
                    </div>
                </div>
                <div class="widget-icon">
                    <div class="icon">
                        <i class="icon-copy dw dw-agenda" aria-hidden="true"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-lg-3 col-md-6 mb-20">
        <div class="card-box height-100-p widget-style3">
            <div class="d-flex flex-wrap">
                <div class="widget-data">
                    <div class="weight-700 font-24 text-dark"><?= total_postingan() ?></div>
                    <div class="font-14 text-secondary weight-500">Total Postingan</div>
                </div>
                <div class="widget-icon">
                    <div class="icon" data-color="#00eccf">
                        <i class="icon-copy dw dw-presentation-2" aria-hidden="true"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row pb-10">
    <div class="col-md-8 mb-20">
        <div class="card-box height-100-p pd-20">
            <div class="d-flex flex-wrap justify-content-between align-items-center pb-0 pb-md-3">
                <div class="h5 mb-md-0">Aktivitas</div>
                <div class="form-group mb-md-0">
                    <select id="dropdown-periode" class="form-control form-control-sm">
                        <option value="semua">Semua</option>
                        <option value="minggu">Seminggu Terakhir</option>
                        <option value="bulan">Sebulan Terakhir</option>
                        <option value="6bulan">6 Bulan Terakhir</option>
                        <option value="tahun">1 Tahun Terakhir</option>
                    </select>
                </div>
            </div>
            <div style="max-height: 400px; overflow-y: auto;">
                <canvas id="activities-chart"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-20">
        <div class="card-box height-100-p pd-20">
            <h2 class="h4 mb-20">Kasus Terselesaikan</h2>
            <canvas id="chart6"></canvas>
            <div id="chart-data"
                data-selesai="<?= total_kasus_selesai() + total_kasus_damai(); ?>"
                data-proses="<?= total_kasus_proses(); ?>">
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('stylesheets') ?>
<link rel="stylesheet" type="text/css" href="/backend/src/plugins/datatables/css/dataTables.bootstrap4.min.css" />
<link rel="stylesheet" type="text/css" href="/backend/src/plugins/datatables/css/responsive.bootstrap4.min.css" />

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>

<script src="/backend/src/plugins/datatables/js/jquery.dataTables.min.js"></script>
<script src="/backend/src/plugins/datatables/js/dataTables.bootstrap4.min.js"></script>
<script src="/backend/src/plugins/datatables/js/dataTables.responsive.min.js"></script>
<script src="/backend/src/plugins/datatables/js/responsive.bootstrap4.min.js"></script>
<script src="/backend/vendors/scripts/dashboard.js"></script>
<script src="/backend/vendors/scripts/dashboard3.js"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const ctx = document.getElementById("activities-chart").getContext("2d");

        // Default data untuk chart
        const chartData = [0, 0, 0, 0]; // Menambahkan 1 slot untuk Kasus Proses

        // Inisialisasi chart
        const activitiesChart = new Chart(ctx, {
            type: "bar",
            data: {
                labels: ["Total Kasus", "Kasus Selesai", "Kasus Damai", "Kasus Proses"], // Menambahkan label baru
                datasets: [{
                    label: "Jumlah Kasus",
                    data: chartData,
                    backgroundColor: [
                        "rgba(75, 192, 192, 0.7)", // Total Kasus
                        "rgba(54, 162, 235, 0.7)", // Kasus Selesai
                        "rgba(255, 159, 64, 0.7)", // Kasus Damai
                        "rgba(255, 206, 86, 0.7)" // Kasus Proses (warna kuning)
                    ],
                    borderColor: [
                        "rgba(75, 192, 192, 1)", // Total Kasus
                        "rgba(54, 162, 235, 1)", // Kasus Selesai
                        "rgba(255, 159, 64, 1)", // Kasus Damai
                        "rgba(255, 206, 86, 1)" // Kasus Proses
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: true,
                        position: "top"
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: "Jumlah Kasus",
                            font: {
                                size: 16,
                                weight: "bold"
                            },
                            color: "#000"
                        }
                    },
                    x: {
                        title: {
                            display: true,
                            text: "Kategori",
                            font: {
                                size: 14
                            },
                            color: "#000"
                        }
                    }
                }
            }
        });

        // Event Listener untuk Dropdown
        document.getElementById("dropdown-periode").addEventListener("change", function() {
            const selectedValue = this.value;
            console.log("Periode yang dikirimkan ke server:", selectedValue);

            fetch("<?= route_to('get-chart-data') ?>", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest' // Tambahkan untuk menghindari konflik
                    },
                    body: JSON.stringify({
                        periode: selectedValue
                    })
                })
                .then(response => response.json())
                .then(data => {
                    console.log("Respon dari server:", data); // Debugging
                    if (!data || data.status === 0) {
                        alert(data.msg || "Data tidak ditemukan");
                        return;
                    }

                    // Update chart data
                    activitiesChart.data.datasets[0].data = [
                        data.totalKasus,
                        data.totalKasusSelesai,
                        data.totalKasusDamai,
                        data.totalKasusProses // Menambahkan data Kasus Proses
                    ];
                    activitiesChart.update();
                })
                .catch(err => console.error("Error:", err));
        });

        // Trigger perubahan pertama kali untuk menampilkan data default
        document.getElementById("dropdown-periode").dispatchEvent(new Event("change"));
    });

    document.addEventListener("DOMContentLoaded", function() {
        // Ambil elemen data
        const chartDataElement = document.getElementById("chart-data");
        const totalSelesai = parseInt(chartDataElement.getAttribute("data-selesai")) || 0;
        const totalProses = parseInt(chartDataElement.getAttribute("data-proses")) || 0;

        // Hitung total kasus
        const totalKasus = totalSelesai + totalProses;

        // Hitung persentase
        const percentageSelesai = totalKasus === 0 ? 0 : (totalSelesai / totalKasus) * 100;
        const percentageProses = totalKasus === 0 ? 0 : (totalProses / totalKasus) * 100;

        // Data untuk chart
        const chartData = {
            labels: ["Kasus Selesai", "Kasus Proses"],
            datasets: [{
                data: [percentageSelesai, percentageProses],
                backgroundColor: [
                    "rgba(54, 162, 235, 0.7)", // Warna untuk kasus selesai
                    "rgba(255, 159, 64, 0.7)" // Warna untuk kasus proses
                ],
                borderColor: [
                    "rgba(54, 162, 235, 1)",
                    "rgba(255, 159, 64, 1)"
                ],
                borderWidth: 1
            }]
        };

        // Inisialisasi chart
        const ctx = document.getElementById("chart6").getContext("2d");
        const chart6 = new Chart(ctx, {
            type: 'pie',
            data: chartData,
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top'
                    },
                    tooltip: {
                        callbacks: {
                            label: function(tooltipItem) {
                                return tooltipItem.label + ': ' + tooltipItem.raw.toFixed(2) + '%';
                            }
                        }
                    }
                }
            }
        });
    });
</script>


<?= $this->endSection() ?>