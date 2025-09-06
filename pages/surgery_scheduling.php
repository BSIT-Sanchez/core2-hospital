<?php
include '../layout/adminLayout.php';

// Page Content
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

    <!-- Surgery Schedule Cards -->
    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">

      <!-- Card 1 -->
      <div class="bg-gray-50 p-4 rounded-lg shadow border border-gray-100">
        <h3 class="text-lg font-semibold text-gray-800 mb-2">John Doe</h3>
        <p class="text-gray-600 text-sm mb-1"><strong>Surgery:</strong> Appendectomy</p>
        <p class="text-gray-600 text-sm mb-1"><strong>OR:</strong> OR-1</p>
        <p class="text-gray-600 text-sm mb-1"><strong>Date & Time:</strong> 2025-08-30 09:00 AM</p>
        <p class="text-gray-600 text-sm mb-3"><strong>Surgeon:</strong> Dr. Smith</p>
        <span class="bg-green-100 text-green-800 text-xs font-medium px-2 py-1 rounded">Scheduled</span>
      </div>

      <!-- Card 2 -->
      <div class="bg-gray-50 p-4 rounded-lg shadow border border-gray-100">
        <h3 class="text-lg font-semibold text-gray-800 mb-2">Jane Smith</h3>
        <p class="text-gray-600 text-sm mb-1"><strong>Surgery:</strong> Knee Replacement</p>
        <p class="text-gray-600 text-sm mb-1"><strong>OR:</strong> OR-2</p>
        <p class="text-gray-600 text-sm mb-1"><strong>Date & Time:</strong> 2025-09-02 11:30 AM</p>
        <p class="text-gray-600 text-sm mb-3"><strong>Surgeon:</strong> Dr. Johnson</p>
        <span class="bg-yellow-100 text-yellow-800 text-xs font-medium px-2 py-1 rounded">Pending</span>
      </div>

      <!-- Card 3 -->
      <div class="bg-gray-50 p-4 rounded-lg shadow border border-gray-100">
        <h3 class="text-lg font-semibold text-gray-800 mb-2">Michael Brown</h3>
        <p class="text-gray-600 text-sm mb-1"><strong>Surgery:</strong> Heart Bypass</p>
        <p class="text-gray-600 text-sm mb-1"><strong>OR:</strong> OR-3</p>
        <p class="text-gray-600 text-sm mb-1"><strong>Date & Time:</strong> 2025-09-05 02:00 PM</p>
        <p class="text-gray-600 text-sm mb-3"><strong>Surgeon:</strong> Dr. Lee</p>
        <span class="bg-red-100 text-red-800 text-xs font-medium px-2 py-1 rounded">Cancelled</span>
      </div>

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
// Open and close modal
function openSurgeryModal() {
  document.getElementById("surgeryModal").classList.remove("hidden");
}
function closeSurgeryModal() {
  document.getElementById("surgeryModal").classList.add("hidden");
}

// Form submission example
document.getElementById("surgeryForm").addEventListener("submit", function(e){
  e.preventDefault();
  alert("Surgery schedule added successfully!");
  closeSurgeryModal();
});
</script>
';

adminLayout($surgeryContent);
?>
