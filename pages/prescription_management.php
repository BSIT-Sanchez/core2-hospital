<?php
include '../layout/adminLayout.php';

$prescriptionManagementContent = '
<div class="p-6">

  <!-- Breadcrumb Navigation -->
<nav class="flex flex-wrap items-center text-gray-500 text-sm mb-4 gap-1">
  <i class="bx bx-notepad text-slate-600 text-lg"></i>
  <a href="../admin/dashboard.php" class="hover:text-slate-600">Dashboard</a>
  <span>/</span>
  <span class="text-slate-700 font-medium truncate">Prescription Management</span>
</nav>

<!-- Page Header -->
<div class="flex flex-col sm:flex-row sm:justify-between sm:items-center mb-6 gap-3 flex-wrap">
  <!-- Title + Icon -->
  <div class="flex items-center gap-2 flex-wrap">
    <i class="bx bx-notepad text-slate-700 text-3xl"></i>
    <h1 class="text-xl sm:text-2xl font-bold text-gray-800 truncate">Prescription Management</h1>
  </div>

  <!-- Add Button -->
  <button onclick="openPrescriptionModal()" 
    class="px-4 py-2 bg-slate-800 text-white rounded-lg hover:bg-slate-700 flex items-center gap-2 whitespace-nowrap mt-2 sm:mt-0">
    <i class="bx bx-plus"></i> Add Prescription
  </button>
</div>

  <!-- Prescription Cards Grid -->
  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <!-- Example Prescription Card -->
    <div class="bg-white p-4 rounded-lg shadow-md border hover:shadow-lg transition">
      <h2 class="text-lg font-semibold text-gray-800 mb-2">Prescription #P-1001</h2>
      <p class="text-gray-600"><span class="font-semibold">Patient:</span> John Doe</p>
      <p class="text-gray-600"><span class="font-semibold">Doctor:</span> Dr. Smith</p>
      <p class="text-gray-600"><span class="font-semibold">Date:</span> 2025-08-24</p>
      <p class="text-gray-600 mb-3"><span class="font-semibold">Medications:</span> Amoxicillin, Paracetamol</p>
      <div class="flex gap-3">
        <button class="text-blue-500 hover:text-blue-700 font-semibold">
          <i class="bx bx-edit"></i> Edit
        </button>
        <button class="text-red-500 hover:text-red-700 font-semibold">
          <i class="bx bx-trash"></i> Delete
        </button>
      </div>
    </div>
    <!-- Repeat cards dynamically -->
  </div>
</div>

<!-- Modal for Adding/Editing Prescription -->
<div id="prescriptionModal" class="hidden fixed inset-0 bg-gray-900 bg-opacity-50 flex items-center justify-center z-50">
  <div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-md">
    <h2 class="text-xl font-bold mb-4">Add / Edit Prescription</h2>
    <form>
      <label class="block mb-2">Patient Name</label>
      <input type="text" class="w-full border p-2 mb-4 rounded" placeholder="Enter patient name" required>

      <label class="block mb-2">Doctor Name</label>
      <input type="text" class="w-full border p-2 mb-4 rounded" placeholder="Enter doctor name" required>

      <label class="block mb-2">Medications</label>
      <textarea class="w-full border p-2 mb-4 rounded" placeholder="Enter prescribed medications" rows="3" required></textarea>

      <label class="block mb-2">Date</label>
      <input type="date" class="w-full border p-2 mb-4 rounded" required>

      <div class="flex justify-end gap-2">
        <button type="button" onclick="closePrescriptionModal()" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">Cancel</button>
        <button type="submit" class="px-4 py-2 bg-slate-800 text-white rounded hover:bg-slate-700">Save</button>
      </div>
    </form>
  </div>
</div>

<script>
  function openPrescriptionModal() {
    document.getElementById("prescriptionModal").classList.remove("hidden");
  }
  function closePrescriptionModal() {
    document.getElementById("prescriptionModal").classList.add("hidden");
  }
</script>
';

adminLayout($prescriptionManagementContent);
?>
