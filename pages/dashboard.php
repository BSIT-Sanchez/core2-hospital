<?php
// Include the admin layout
include '../layout/adminLayout.php';

// Page Content - Note: The card titles have been slightly adjusted to better reflect the API data.
$dashboardContent = '
<div class="p-6">

  <nav class="flex items-center text-gray-500 text-sm mb-6">
    <i class="bx bx-home text-slate-600 text-lg mr-1"></i>
    <a href="dashboard.php" class="hover:text-slate-600">Dashboard</a>
  </nav>

  <div class="flex items-center gap-3 mb-6">
    <i class="bx bxs-dashboard text-slate-700 text-3xl"></i>
    <h1 class="text-2xl font-bold text-gray-800">Dashboard</h1>
  </div>

  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
    <div class="bg-white rounded-xl shadow p-4">
      <h2 class="text-lg font-semibold text-gray-700">Total Patients</h2>
      <p id="count_patients" class="text-3xl font-bold text-blue-600 mt-2">--</p>
    </div>
    <div class="bg-white rounded-xl shadow p-4">
      <h2 class="text-lg font-semibold text-gray-700">ER Schedules</h2>
      <p id="count_er_schedules" class="text-3xl font-bold text-green-600 mt-2">--</p>
    </div>
    <div class="bg-white rounded-xl shadow p-4">
      <h2 class="text-lg font-semibold text-gray-700">Lab Records</h2>
      <p id="count_lab_records" class="text-3xl font-bold text-yellow-600 mt-2">--</p>
    </div>
    <div class="bg-white rounded-xl shadow p-4">
      <h2 class="text-lg font-semibold text-gray-700">Outpatient Appointments</h2>
      <p id="count_outpatient_appointments" class="text-3xl font-bold text-red-600 mt-2">--</p>
    </div>
  </div>

  <div class="mt-10">
    <h2 class="text-xl font-bold text-gray-800 mb-4">Graphical Reports</h2>
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
      <div class="bg-white shadow rounded-xl p-4">
        <h3 class="text-lg font-semibold text-gray-700 mb-2">Statistics Overview (API Data)</h3>
        <div class="h-64">
          <canvas id="quickStatsChart"></canvas>
        </div>
      </div>
      <div class="bg-white shadow rounded-xl p-4">
        <h3 class="text-lg font-semibold text-gray-700 mb-2">Patient Status (Static/Placeholder Data)</h3>
        <div class="h-64">
          <canvas id="patientStatusChart"></canvas>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // API Endpoint URL for counts
    const API_URL = "../api/dashboard_counts.php"; 

    /**
     * Fetches dashboard counts from the API and updates the UI elements.
     */
    async function loadDashboardCounts() {
        try {
            const response = await fetch(API_URL);
            
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            
            const result = await response.json();
            
            if (result.status === "success" && result.data) {
                const counts = result.data;
                
                // 1. Update Quick Stat Cards
                document.getElementById("count_patients").textContent = counts.patients.toLocaleString();
                document.getElementById("count_er_schedules").textContent = counts.er_schedules.toLocaleString();
                document.getElementById("count_lab_records").textContent = counts.lab_records.toLocaleString();
                document.getElementById("count_outpatient_appointments").textContent = counts.outpatient_appointments.toLocaleString();

                // 2. Update Charts with fetched data
                updateQuickStatsChart(counts);

            } else {
                console.error("API Error:", result.message);
                alert("Failed to load dashboard data: " + result.message);
            }

        } catch (error) {
            console.error("Fetch Error:", error);
            alert("Network error: Could not connect to the dashboard API.");
        }
    }

    /**
     * Initializes and updates the Bar Chart with dynamic API data.
     * @param {Object} counts - The data object from the API.
     */
    function updateQuickStatsChart(counts) {
        const chartData = [
            counts.patients, 
            counts.er_schedules, 
            counts.lab_records, 
            counts.outpatient_appointments
        ];

        const barCtx = document.getElementById("quickStatsChart").getContext("2d");
        new Chart(barCtx, {
            type: "bar",
            data: {
                labels: ["Patients", "ER Schedules", "Lab Records", "Outpatient Appts"],
                datasets: [{
                    label: "Record Counts",
                    data: chartData,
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
    }

    // --- Static Pie Chart (Kept original logic for demonstration) ---
    const pieCtx = document.getElementById("patientStatusChart").getContext("2d");
    new Chart(pieCtx, {
        type: "pie",
        data: {
            labels: ["Admitted", "Discharged", "Outpatient"],
            datasets: [{
                label: "Patient Status",
                data: [60, 25, 15], // Static data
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

    // Load data when the document is ready
    document.addEventListener("DOMContentLoaded", loadDashboardCounts);
</script>
';

// Render with layout
adminLayout($dashboardContent);
?>