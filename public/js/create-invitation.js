// Import jQuery
const $ = require("jquery")

$(document).ready(() => {
  const currentStep = 1
  const totalSteps = 4

  // Load themes for step 1
  loadThemesForSelection()

  // Navigation buttons
  $("#nextBtn").on("click", nextStep)
  $("#prevBtn").on("click", prevStep)

  // Form submission
  $("#createInvitationForm").on("submit", (e) => {
    e.preventDefault()
    createInvitation()
  })

  // Auto-generate slug from names
  $('input[name="groomName"], input[name="brideName"]').on("input", () => {
    generateSlug()
  })
})

function loadThemesForSelection() {
  const themes = [
    {
      id: 1,
      name: "Elegant Rose",
      image: "/placeholder.svg?height=150&width=200",
      price: "Gratis",
    },
    {
      id: 2,
      name: "Modern Minimalist",
      image: "/placeholder.svg?height=150&width=200",
      price: "Rp 50K",
    },
    {
      id: 3,
      name: "Classic Gold",
      image: "/placeholder.svg?height=150&width=200",
      price: "Rp 75K",
    },
    {
      id: 4,
      name: "Floral Garden",
      image: "/placeholder.svg?height=150&width=200",
      price: "Rp 60K",
    },
  ]

  const container = $("#themeSelection")
  container.empty()

  themes.forEach((theme) => {
    const themeCard = `
            <div class="col-md-6 col-lg-3">
                <div class="theme-option" data-theme-id="${theme.id}">
                    <img src="${theme.image}" alt="${theme.name}" class="img-fluid rounded">
                    <div class="p-2 text-center">
                        <h6 class="mb-1">${theme.name}</h6>
                        <small class="text-primary fw-bold">${theme.price}</small>
                    </div>
                </div>
            </div>
        `
    container.append(themeCard)
  })

  // Theme selection
  $(".theme-option").on("click", function () {
    $(".theme-option").removeClass("selected")
    $(this).addClass("selected")
  })
}

function nextStep() {
  if (validateCurrentStep()) {
    if (window.currentStep < window.totalSteps) {
      window.currentStep++
      updateStepDisplay()
    }
  }
}

function prevStep() {
  if (window.currentStep > 1) {
    window.currentStep--
    updateStepDisplay()
  }
}

function updateStepDisplay() {
  // Update step indicators
  $(".step-item").removeClass("active")
  $(`.step-item:nth-child(${window.currentStep * 2 - 1})`).addClass("active")

  // Update step content
  $(".step-content").removeClass("active")
  $(`#step${window.currentStep}`).addClass("active")

  // Update navigation buttons
  $("#prevBtn").toggle(window.currentStep > 1)
  $("#nextBtn").toggle(window.currentStep < window.totalSteps)
  $("#submitBtn").toggle(window.currentStep === window.totalSteps)
}

function validateCurrentStep() {
  switch (window.currentStep) {
    case 1:
      if (!$(".theme-option.selected").length) {
        showAlert("warning", "Silakan pilih tema terlebih dahulu.")
        return false
      }
      break
    case 2:
      const requiredFields = ["groomName", "brideName"]
      for (const field of requiredFields) {
        if (!$(`input[name="${field}"]`).val().trim()) {
          showAlert("warning", "Silakan lengkapi nama mempelai.")
          return false
        }
      }
      break
    case 3:
      const eventFields = [
        "akadDate",
        "akadTime",
        "akadLocation",
        "receptionDate",
        "receptionTime",
        "receptionLocation",
      ]
      for (const field of eventFields) {
        if (!$(`input[name="${field}"], textarea[name="${field}"]`).val().trim()) {
          showAlert("warning", "Silakan lengkapi detail acara.")
          return false
        }
      }
      break
    case 4:
      if (!$('input[name="slug"]').val().trim()) {
        showAlert("warning", "Silakan isi slug undangan.")
        return false
      }
      break
  }
  return true
}

function generateSlug() {
  const groomName = $('input[name="groomName"]').val().trim()
  const brideName = $('input[name="brideName"]').val().trim()

  if (groomName && brideName) {
    const slug = `${brideName.toLowerCase()}-${groomName.toLowerCase()}`
      .replace(/[^a-z0-9\s-]/g, "")
      .replace(/\s+/g, "-")
      .replace(/-+/g, "-")

    $('input[name="slug"]').val(slug)
  }
}

function createInvitation() {
  const formData = new FormData($("#createInvitationForm")[0])

  // Show loading
  const submitBtn = $("#submitBtn")
  const originalText = submitBtn.html()
  submitBtn.html('<span class="loading"></span> Membuat Undangan...')
  submitBtn.prop("disabled", true)

  // Simulate API call
  setTimeout(() => {
    // Reset button
    submitBtn.html(originalText)
    submitBtn.prop("disabled", false)

    showAlert("success", "Undangan berhasil dibuat!")

    // Redirect to dashboard
    setTimeout(() => {
      window.location.href = "dashboard.html"
    }, 2000)
  }, 3000)
}

function showAlert(type, message) {
  const alertHtml = `
        <div class="alert alert-${type} alert-dismissible fade show position-fixed" 
             style="top: 100px; right: 20px; z-index: 9999; min-width: 300px;" role="alert">
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `

  $("body").append(alertHtml)

  setTimeout(() => {
    $(".alert").alert("close")
  }, 5000)
}

// Add CSS for theme selection
const additionalCSS = `
<style>
.step-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    position: relative;
}

.step-number {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #e9ecef;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    margin-bottom: 0.5rem;
    transition: all 0.3s ease;
}

.step-item.active .step-number {
    background: var(--primary-color);
    color: white;
}

.step-line {
    flex: 1;
    height: 2px;
    background: #e9ecef;
    margin: 0 1rem;
    align-self: center;
    margin-top: -20px;
}

.step-content {
    display: none;
}

.step-content.active {
    display: block;
    animation: fadeIn 0.5s ease-in;
}

.theme-option {
    border: 2px solid #e9ecef;
    border-radius: 10px;
    cursor: pointer;
    transition: all 0.3s ease;
    overflow: hidden;
}

.theme-option:hover {
    border-color: var(--primary-color);
    transform: translateY(-2px);
}

.theme-option.selected {
    border-color: var(--primary-color);
    background: #ffeef7;
}

.theme-option img {
    height: 120px;
    object-fit: cover;
    width: 100%;
}

@media (max-width: 768px) {
    .step-line {
        display: none;
    }
    
    .d-flex.justify-content-between {
        flex-direction: column;
        gap: 1rem;
    }
}
</style>
`

$("head").append(additionalCSS)

// Declare variables globally
window.currentStep = 1
window.totalSteps = 4
