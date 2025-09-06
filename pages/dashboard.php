<?php
// Include the admin layout
include '../layout/adminLayout.php';

// Page Content
$dashboardContent = '
<div class="p-6">

  <!-- Breadcrumb Navigation -->
  <nav class="flex items-center text-gray-500 text-sm mb-6">
    <i class="bx bx-home text-slate-600 text-lg mr-1"></i>
    <a href="dashboard.php" class="hover:text-slate-600">Dashboard</a>
  </nav>

  <!-- Page Header -->
  <div class="flex items-center gap-3 mb-6">
    <i class="bx bxs-dashboard text-slate-700 text-3xl"></i>
    <h1 class="text-2xl font-bold text-gray-800">Dashboard</h1>
  </div>

  <!-- Quick Stats -->
  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
    <div class="bg-white rounded-xl shadow p-4">
      <h2 class="text-lg font-semibold text-gray-700">Total Patients</h2>
      <p class="text-3xl font-bold text-blue-600 mt-2">1,245</p>
    </div>
    <div class="bg-white rounded-xl shadow p-4">
      <h2 class="text-lg font-semibold text-gray-700">Scheduled Surgeries</h2>
      <p class="text-3xl font-bold text-green-600 mt-2">37</p>
    </div>
    <div class="bg-white rounded-xl shadow p-4">
      <h2 class="text-lg font-semibold text-gray-700">Pending Lab Results</h2>
      <p class="text-3xl font-bold text-yellow-600 mt-2">12</p>
    </div>
    <div class="bg-white rounded-xl shadow p-4">
      <h2 class="text-lg font-semibold text-gray-700">Pharmacy Requests</h2>
      <p class="text-3xl font-bold text-red-600 mt-2">8</p>
    </div>
  </div>

  <!-- Charts -->
  <div class="mt-10">
    <h2 class="text-xl font-bold text-gray-800 mb-4">Graphical Reports</h2>
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
      <div class="bg-white shadow rounded-xl p-4">
        <h3 class="text-lg font-semibold text-gray-700 mb-2">Statistics Overview</h3>
        <div class="h-64">
          <canvas id="quickStatsChart"></canvas>
        </div>
      </div>
      <div class="bg-white shadow rounded-xl p-4">
        <h3 class="text-lg font-semibold text-gray-700 mb-2">Patient Status</h3>
        <div class="h-64">
          <canvas id="patientStatusChart"></canvas>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Include Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  // Bar Chart for Quick Stats
  const barCtx = document.getElementById("quickStatsChart").getContext("2d");
  new Chart(barCtx, {
    type: "bar",
    data: {
      labels: ["Total Patients", "Surgeries", "Lab Results", "Pharmacy"],
      datasets: [{
        label: "Current Stats",
        data: [1245, 37, 12, 8],
        backgroundColor: [
          "rgba(59, 130, 246, 0.6)",
          "rgba(16, 185, 129, 0.6)",
          "rgba(245, 158, 11, 0.6)",
          "rgba(239, 68, 68, 0.6)"
        ],
        borderColor: [
          "rgba(59, 130, 246, 1)",
          "rgba(16, 185, 129, 1)",
          "rgba(245, 158, 11, 1)",
          "rgba(239, 68, 68, 1)"
        ],
        borderWidth: 1
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      scales: { y: { beginAtZero: true } },
      plugins: { legend: { display: false } }
    }
  });

  // Pie Chart for Patient Status
  const pieCtx = document.getElementById("patientStatusChart").getContext("2d");
  new Chart(pieCtx, {
    type: "pie",
    data: {
      labels: ["Admitted", "Discharged", "Outpatient"],
      datasets: [{
        label: "Patient Status",
        data: [60, 25, 15],
        backgroundColor: [
          "rgba(16, 185, 129, 0.7)",
          "rgba(245, 158, 11, 0.7)",
          "rgba(107, 114, 128, 0.7)"
        ],
        borderColor: [
          "rgba(16, 185, 129, 1)",
          "rgba(245, 158, 11, 1)",
          "rgba(107, 114, 128, 1)"
        ],
        borderWidth: 1
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: { legend: { position: "top" } }
    }
  });
</script>
';

// Render with layout
adminLayout($dashboardContent);
?>
