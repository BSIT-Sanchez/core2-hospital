<?php
include '../layout/adminLayout.php';

$surgeryContent = '
<div class="p-6">
<!-- Breadcrumb Navigation -->
<nav class="flex flex-wrap items-center text-gray-500 text-sm mb-2 gap-1">
  <i class="bx bx-home text-slate-600 text-lg"></i>
  <a href="../admin/dashboard.php" class="hover:text-slate-600">Dashboard</a>
  <span>/</span>
  <span class="text-slate-700 font-medium">Surgery & Operating Room Scheduling</span>
</nav>

<!-- Page Header -->
<div class="flex flex-col sm:flex-row sm:justify-between sm:items-center mb-6 gap-3">
  <!-- Title -->
  <div class="flex items-center gap-2 flex-wrap">
    <i class="bx bx-calendar-check text-slate-700 text-3xl"></i>
    <h1 class="text-xl sm:text-2xl font-bold text-gray-800">Surgery & Operating Room Scheduling</h1>
  </div>

  <!-- Button -->
  <div class="flex justify-start sm:justify-end">
    <button onclick="openSurgeryModal()" class="px-4 py-2 bg-slate-800 text-white rounded-lg shadow hover:bg-slate-700 flex items-center gap-2 whitespace-nowrap">
      <i class="bx bx-plus"></i> Add New Surgery Schedule
    </button>
  </div>
</div>

<!-- Scheduling Content Section -->
<div class="bg-white shadow rounded-lg p-6">
  <h2 class="text-xl font-semibold mb-4 text-slate-700">Schedule Overview</h2>
  <p class="text-gray-600 mb-6">Here you can manage surgeries, assign operating rooms, and schedule medical teams.</p>

  <!-- Dynamic Surgery Schedule Cards -->
  <div id="surgeryList" class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
    <!-- Loaded via JavaScript -->
  </div>
</div>
</div>

<!-- Add Surgery Schedule Modal -->
<div id="surgeryModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
  <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6 relative">
    <h2 class="text-xl font-semibold mb-4">Add Surgery Schedule</h2>
    <form id="surgeryForm">
      <label class="block mb-2 text-sm font-medium">Patient Name</label>
      <input type="text" name="patient_name" class="w-full border rounded p-2 mb-3" placeholder="Enter patient name" required>

      <label class="block mb-2 text-sm font-medium">Surgery Type</label>
      <input type="text" name="surgery_type" class="w-full border rounded p-2 mb-3" placeholder="Enter surgery type" required>

      <label class="block mb-2 text-sm font-medium">Operating Room</label>
      <input type="text" name="or_room" class="w-full border rounded p-2 mb-3" placeholder="Enter OR room" required>

      <label class="block mb-2 text-sm font-medium">Date & Time</label>
      <input type="datetime-local" name="datetime" class="w-full border rounded p-2 mb-3" required>

      <label class="block mb-2 text-sm font-medium">Surgeon</label>
      <input type="text" name="surgeon" class="w-full border rounded p-2 mb-4" placeholder="Enter surgeon name" required>

      <div class="flex justify-end gap-2">
        <button type="button" onclick="closeSurgeryModal()" class="px-4 py-2 border rounded hover:bg-gray-100">Cancel</button>
        <button type="submit" class="px-4 py-2 bg-slate-800 text-white rounded hover:bg-slate-700">Add Schedule</button>
      </div>
    </form>
    <button onclick="closeSurgeryModal()" class="absolute top-3 right-3 text-gray-600">
      <i class="bx bx-x text-2xl"></i>
    </button>
  </div>
</div>

<script>
const API_URL = "https://core2.hospitalmngt2.com/api/surgeries.php";

// Modal Controls
function openSurgeryModal() {
  document.getElementById("surgeryModal").classList.remove("hidden");
}
function closeSurgeryModal() {
  document.getElementById("surgeryModal").classList.add("hidden");
}

// Fetch All Surgery Schedules
async function loadSurgeries() {
  try {
    const res = await fetch(API_URL);
    const surgeries = await res.json();
    const container = document.getElementById("surgeryList");
    container.innerHTML = "";

    if (surgeries.length === 0) {
      container.innerHTML = "<p class=\'text-gray-500\'>No surgery schedules found.</p>";
      return;
    }

    surgeries.forEach(s => {
      const statusColor = {
        "Scheduled": "bg-green-100 text-green-800",
        "Pending": "bg-yellow-100 text-yellow-800",
        "Cancelled": "bg-red-100 text-red-800",
        "Completed": "bg-blue-100 text-blue-800"
      }[s.status] || "bg-gray-100 text-gray-800";

      container.innerHTML += `
        <div class="bg-gray-50 p-4 rounded-lg shadow border border-gray-100">
          <h3 class="text-lg font-semibold text-gray-800 mb-2">${s.patient_name}</h3>
          <p class="text-gray-600 text-sm mb-1"><strong>Surgery:</strong> ${s.surgery_type}</p>
          <p class="text-gray-600 text-sm mb-1"><strong>OR:</strong> ${s.or_room}</p>
          <p class="text-gray-600 text-sm mb-1"><strong>Date & Time:</strong> ${new Date(s.datetime).toLocaleString()}</p>
          <p class="text-gray-600 text-sm mb-3"><strong>Surgeon:</strong> ${s.surgeon}</p>
          <span class="${statusColor} text-xs font-medium px-2 py-1 rounded">${s.status}</span>
        </div>`;
    });
  } catch (err) {
    console.error("Error loading surgeries:", err);
  }
}

// Handle Add Surgery
document.getElementById("surgeryForm").addEventListener("submit", async function(e){
  e.preventDefault();

  const formData = new FormData(this);
  const data = Object.fromEntries(formData.entries());
  data.status = "Scheduled"; // default

  try {
    const res = await fetch(API_URL, {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(data)
    });

    const result = await res.json();

    if (result.status === "success") {
      alert("✅ Surgery schedule added successfully!");
      closeSurgeryModal();
      this.reset();
      loadSurgeries();
    } else {
      alert("❌ Error: " + result.message);
    }
  } catch (err) {
    console.error("Error submitting form:", err);
    alert("⚠️ Failed to connect to server.");
  }
});

// Load data on page ready
document.addEventListener("DOMContentLoaded", loadSurgeries);
</script>
';

adminLayout($surgeryContent);
?>
