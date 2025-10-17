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
    <div id="dietContainer" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 m-10">
      <!-- Dynamic cards load here -->
    </div>
  </div>
</div>

<!-- Modal -->
<div id="dietModal" class="fixed inset-0 hidden bg-gray-900 bg-opacity-50 flex justify-center items-center z-50">
  <div class="bg-white w-[500px] rounded-lg shadow-lg p-6 relative">
    <button onclick="closeModal()" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700">
      <i class="bx bx-x text-2xl"></i>
    </button>
    
    <h2 class="text-xl font-semibold mb-4">Add Diet Plan</h2>
    
    <form id="dietForm" class="space-y-4" enctype="multipart/form-data">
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
const apiUrl = "https://core2.hospitalmngt2.com/api/diet_plans.php"; // ✅ Update to your actual path

// Load all diet plans
async function loadDiets() {
  try {
    const res = await fetch(apiUrl);
    const diets = await res.json();

    const container = document.getElementById("dietContainer");
    container.innerHTML = "";

    if (Array.isArray(diets) && diets.length > 0) {
      diets.forEach(diet => {
       const baseUrl = "https://core2.hospitalmngt2.com/";
const image = diet.image ? baseUrl + diet.image : "../images/default_food.jpg";


        container.innerHTML += `
          <div class="bg-white border rounded-xl shadow hover:shadow-lg transition overflow-hidden">
            <img src="${image}" alt="${diet.plan}" class="w-full h-32 object-cover">
            <div class="p-4">
              <h3 class="text-lg font-semibold text-gray-800">${diet.patient_name}</h3>
              <p class="text-gray-600 text-sm mb-2">${diet.plan_name}</p>
              <p class="text-sm text-gray-500">Calories: ${diet.calories} kcal/day</p>
              <p class="text-sm text-gray-500 mb-3">Start: ${diet.start_date}</p>
              <span class="bg-${getStatusColor(diet.status)}-100 text-${getStatusColor(diet.status)}-800 px-3 py-1 rounded-full text-xs">${diet.status}</span>
            </div>
          </div>
        `;
      });
    } else {
      container.innerHTML = "<p class='text-center text-gray-500 col-span-3'>No diet plans found.</p>";
    }
  } catch (err) {
    console.error("Error loading diets:", err);
  }
}

// Helper for status color
function getStatusColor(status) {
  switch (status) {
    case "Active": return "green";
    case "Pending": return "yellow";
    case "Completed": return "blue";
    default: return "gray";
  }
}

// Submit new diet plan
document.getElementById("dietForm").addEventListener("submit", async (e) => {
  e.preventDefault();

  const formData = new FormData(e.target);

  try {
    const res = await fetch(apiUrl, {
      method: "POST",
      body: formData,
    });

    const data = await res.json();
    alert(data.message || "Saved successfully!");
    closeModal();
    loadDiets();
  } catch (err) {
    console.error("Error saving diet:", err);
    alert("Failed to save diet plan");
  }
});

// Modal control
function openModal() {
  document.getElementById("dietModal").classList.remove("hidden");
}
function closeModal() {
  document.getElementById("dietModal").classList.add("hidden");
  document.getElementById("dietForm").reset();
  document.getElementById("imagePreview").classList.add("hidden");
}

// Image preview
function previewImage(event) {
  const imagePreview = document.getElementById('imagePreview');
  imagePreview.src = URL.createObjectURL(event.target.files[0]);
  imagePreview.classList.remove('hidden');
}

// Load diets on page load
document.addEventListener("DOMContentLoaded", loadDiets);
</script>
