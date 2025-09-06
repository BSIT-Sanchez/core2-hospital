<?php
include '../layout/adminLayout.php';

$dietContent = '
<div class="p-6">

<!-- Breadcrumb Navigation with Add Button -->
<div class="flex flex-col sm:flex-row sm:justify-between sm:items-center mb-6 gap-3 flex-wrap">
  <!-- Breadcrumb -->
  <nav class="flex flex-wrap items-center text-gray-500 text-sm gap-1">
    <i class="bx bx-food-menu text-slate-600 text-lg"></i>
    <a href="../admin/dashboard.php" class="hover:text-slate-600">Dashboard</a>
    <span>/</span>
    <span class="text-slate-700 font-medium">Diet & Nutrition Management</span>
  </nav>

  <!-- Add Button -->
  <div class="flex justify-start sm:justify-end">
    <button onclick="openModal()" 
      class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-white rounded-lg shadow flex items-center gap-2 whitespace-nowrap">
      <i class="bx bx-plus"></i> Add New Diet Plan
    </button>
  </div>
</div>



  <!-- Page Header -->
  <div class="flex items-center gap-3 mb-6">
    <i class="bx bx-bowl-rice text-slate-700 text-3xl"></i>
    <h1 class="text-2xl font-bold text-gray-800">Diet & Nutrition Management</h1>
  </div>

  <!-- Diet Plan Section -->
  <div class="bg-white shadow rounded-lg overflow-hidden">

    <!-- Card Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 m-10">

      <!-- Card 1 -->
      <div class="bg-white border rounded-xl shadow hover:shadow-lg transition overflow-hidden">
        <img src="../images/food1.jpg" alt="Low Carb" class="w-full h-32 object-cover">
        <div class="p-4">
          <h3 class="text-lg font-semibold text-gray-800">John Doe</h3>
          <p class="text-gray-600 text-sm mb-2">Low-Carb Meal Plan</p>
          <p class="text-sm text-gray-500">Calories: 1800 kcal/day</p>
          <p class="text-sm text-gray-500 mb-3">Start: 2025-08-20</p>
          <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-xs">Active</span>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="bg-white border rounded-xl shadow hover:shadow-lg transition overflow-hidden">
        <img src="../images/food2.jpg" alt="High Protein" class="w-full h-32 object-cover">
        <div class="p-4">
          <h3 class="text-lg font-semibold text-gray-800">Jane Smith</h3>
          <p class="text-gray-600 text-sm mb-2">High-Protein Diet</p>
          <p class="text-sm text-gray-500">Calories: 2000 kcal/day</p>
          <p class="text-sm text-gray-500 mb-3">Start: 2025-08-15</p>
          <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-xs">Pending</span>
        </div>
      </div>

      <!-- Card 3 -->
      <div class="bg-white border rounded-xl shadow hover:shadow-lg transition overflow-hidden">
        <img src="../images/food3.jpg" alt="Vegan Diet" class="w-full h-32 object-cover">
        <div class="p-4">
          <h3 class="text-lg font-semibold text-gray-800">Mark Taylor</h3>
          <p class="text-gray-600 text-sm mb-2">Vegan Diet Plan</p>
          <p class="text-sm text-gray-500">Calories: 1500 kcal/day</p>
          <p class="text-sm text-gray-500 mb-3">Start: 2025-08-18</p>
          <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-xs">Completed</span>
        </div>
      </div>

    </div>
  </div>
</div>

<!-- Modal -->
<div id="dietModal" class="fixed inset-0 hidden bg-gray-900 bg-opacity-50 flex justify-center items-center z-50">
  <div class="bg-white w-[500px] rounded-lg shadow-lg p-6 relative">
    <button onclick="closeModal()" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700">
      <i class="bx bx-x text-2xl"></i>
    </button>
    
    <h2 class="text-xl font-semibold mb-4">Edit Diet Plan</h2>
    
    <form id="dietForm" class="space-y-4">
      <!-- Patient Name -->
      <div>
        <label class="block text-sm font-medium text-gray-700">Patient Name</label>
        <input type="text" id="modalPatient" name="patient" class="w-full border rounded-lg p-2" required>
      </div>

      <!-- Plan Name -->
      <div>
        <label class="block text-sm font-medium text-gray-700">Diet Plan</label>
        <input type="text" id="modalPlan" name="plan" class="w-full border rounded-lg p-2" required>
      </div>

      <!-- Calories -->
      <div>
        <label class="block text-sm font-medium text-gray-700">Calories (kcal/day)</label>
        <input type="number" id="modalCalories" name="calories" class="w-full border rounded-lg p-2" required>
      </div>

      <!-- Start Date -->
      <div>
        <label class="block text-sm font-medium text-gray-700">Start Date</label>
        <input type="date" id="modalStartDate" name="start_date" class="w-full border rounded-lg p-2" required>
      </div>

      <!-- Status -->
      <div>
        <label class="block text-sm font-medium text-gray-700">Status</label>
        <select id="modalStatus" name="status" class="w-full border rounded-lg p-2">
          <option value="Active">Active</option>
          <option value="Pending">Pending</option>
          <option value="Completed">Completed</option>
        </select>
      </div>

      <!-- Image Upload -->
      <div>
        <label class="block text-sm font-medium text-gray-700">Upload Diet Plan Image</label>
        <input 
          type="file" 
          id="modalImage" 
          name="image" 
          accept="image/*" 
          class="w-full border rounded-lg p-2"
          onchange="previewImage(event)">
        
        <!-- Image Preview -->
        <div class="mt-2">
          <img id="imagePreview" src="" alt="Preview" class="w-32 h-32 object-cover rounded-lg hidden border">
        </div>
      </div>

      <!-- Action Buttons -->
      <div class="flex justify-end gap-3 mt-4">
        <button type="button" onclick="closeModal()" class="px-4 py-2 rounded-lg bg-gray-300 hover:bg-gray-400">Cancel</button>
        <button type="submit" class="px-4 py-2 rounded-lg bg-slate-800 text-white hover:bg-slate-700">Save</button>
      </div>
    </form>
  </div>
</div>
';

adminLayout($dietContent);
?>

<script>
function openModal(patient = "", plan = "", calories = "") {
    document.getElementById("dietModal").classList.remove("hidden");
    document.getElementById("modalPatient").value = patient;
    document.getElementById("modalPlan").value = plan;
    document.getElementById("modalCalories").value = calories;
}
function closeModal() {
    document.getElementById("dietModal").classList.add("hidden");
}
    
function previewImage(event) {
  const imagePreview = document.getElementById('imagePreview');
  imagePreview.src = URL.createObjectURL(event.target.files[0]);
  imagePreview.classList.remove('hidden');
}
</script>
