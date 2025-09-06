<?php
include '../layout/adminLayout.php';

$drugInventoryContent = '
<div class="p-6">

<!-- Breadcrumb Navigation -->
<nav class="flex flex-wrap items-center text-gray-500 text-sm mb-4 gap-1">
  <i class="bx bx-capsule text-slate-600 text-lg"></i>
  <a href="../admin/dashboard.php" class="hover:text-slate-600">Dashboard</a>
  <span>/</span>
  <span class="text-slate-700 font-medium truncate">Drug Inventory Management</span>
</nav>

<!-- Page Header -->
<div class="flex flex-col sm:flex-row sm:justify-between sm:items-center mb-6 gap-3 flex-wrap">
  <!-- Title + Icon -->
  <div class="flex items-center gap-2 flex-wrap">
    <i class="bx bx-capsule text-slate-700 text-3xl"></i>
    <h1 class="text-xl sm:text-2xl font-bold text-gray-800 truncate">Drug Inventory Management</h1>
  </div>

  <!-- Add Button -->
  <button onclick="openDrugModal()" 
    class="px-4 py-2 bg-slate-800 text-white rounded-lg hover:bg-slate-700 flex items-center gap-2 whitespace-nowrap mt-2 sm:mt-0">
    <i class="bx bx-plus"></i> Add Drug
  </button>
</div>


  <!-- Drug Card Grid -->
  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <!-- Example Drug Card -->
    <div class="bg-white p-4 rounded-lg shadow-md border hover:shadow-lg transition">
      <h2 class="text-xl font-semibold text-gray-800 mb-2">Amoxicillin</h2>
      <p class="text-gray-600"><span class="font-semibold">Category:</span> Antibiotic</p>
      <p class="text-gray-600"><span class="font-semibold">Stock:</span> 250</p>
      <p class="text-gray-600 mb-3"><span class="font-semibold">Expiry:</span> 2026-05-10</p>
      <div class="flex gap-3">
        <button class="text-blue-500 hover:text-blue-700 font-semibold">
          <i class="bx bx-edit"></i> Edit
        </button>
        <button class="text-red-500 hover:text-red-700 font-semibold">
          <i class="bx bx-trash"></i> Delete
        </button>
      </div>
    </div>
    <!-- Repeat for other drugs dynamically -->
  </div>
</div>

<!-- Modal for Adding/Editing Drug -->
<div id="drugModal" class="hidden fixed inset-0 bg-gray-900 bg-opacity-50 flex items-center justify-center z-50">
  <div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-md">
    <h2 class="text-xl font-bold mb-4">Add / Edit Drug</h2>
    <form>
      <label class="block mb-2">Drug Name</label>
      <input type="text" class="w-full border p-2 mb-4 rounded" placeholder="Enter drug name" required>

      <label class="block mb-2">Category</label>
      <input type="text" class="w-full border p-2 mb-4 rounded" placeholder="Enter category" required>

      <label class="block mb-2">Stock Quantity</label>
      <input type="number" class="w-full border p-2 mb-4 rounded" placeholder="Enter stock" required>

      <label class="block mb-2">Expiry Date</label>
      <input type="date" class="w-full border p-2 mb-4 rounded" required>

      <div class="flex justify-end gap-2">
        <button type="button" onclick="closeDrugModal()" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">Cancel</button>
        <button type="submit" class="px-4 py-2 bg-slate-800 text-white rounded hover:bg-slate-700">Save</button>
      </div>
    </form>
  </div>
</div>

<script>
  function openDrugModal() {
    document.getElementById("drugModal").classList.remove("hidden");
  }
  function closeDrugModal() {
    document.getElementById("drugModal").classList.add("hidden");
  }
</script>
';

adminLayout($drugInventoryContent);
?>
