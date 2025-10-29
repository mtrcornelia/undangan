"use client"

$(document).ready(() => {
  let currentPage = 1
  let currentFilter = "all"
  let currentSort = "popular"

  // Load themes
  loadThemes()

  // Filter buttons
  $("[data-filter]").on("click", function () {
    $("[data-filter]").removeClass("active")
    $(this).addClass("active")
    currentFilter = $(this).data("filter")
    currentPage = 1
    loadThemes()
  })

  // Sort dropdown
  $("#sortBy").on("change", function () {
    currentSort = $(this).val()
    currentPage = 1
    loadThemes()
  })

  // Load more button
  $("#loadMore").on("click", () => {
    currentPage++
    loadThemes(true)
  })
})

function loadThemes(append = false) {
  const themes = [
    {
      id: 1,
      name: "Elegant Rose",
      category: "elegant",
      price: "Gratis",
      image: "/placeholder.svg?height=250&width=350",
      description: "Tema elegan dengan nuansa bunga mawar yang romantis",
      demo: "invitation-sample.html",
    },
    {
      id: 2,
      name: "Modern Minimalist",
      category: "modern",
      price: "Rp 50K",
      image: "/placeholder.svg?height=250&width=350",
      description: "Desain modern dan minimalis untuk pasangan kontemporer",
      demo: "invitation-sample.html",
    },
    {
      id: 3,
      name: "Classic Gold",
      category: "classic",
      price: "Rp 75K",
      image: "/placeholder.svg?height=250&width=350",
      description: "Tema klasik dengan sentuhan emas yang mewah",
      demo: "invitation-sample.html",
    },
    {
      id: 4,
      name: "Floral Garden",
      category: "floral",
      price: "Rp 60K",
      image: "/placeholder.svg?height=250&width=350",
      description: "Tema taman bunga yang segar dan natural",
      demo: "invitation-sample.html",
    },
    {
      id: 5,
      name: "Royal Blue",
      category: "elegant",
      price: "Rp 80K",
      image: "/placeholder.svg?height=250&width=350",
      description: "Tema elegan dengan warna biru royal yang memukau",
      demo: "invitation-sample.html",
    },
    {
      id: 6,
      name: "Rustic Wood",
      category: "classic",
      price: "Rp 65K",
      image: "/placeholder.svg?height=250&width=350",
      description: "Tema rustic dengan nuansa kayu yang hangat",
      demo: "invitation-sample.html",
    },
  ]

  // Filter themes
  let filteredThemes = themes
  if (window.currentFilter !== "all") {
    filteredThemes = themes.filter((theme) => theme.category === window.currentFilter)
  }

  // Sort themes
  filteredThemes.sort((a, b) => {
    switch (window.currentSort) {
      case "newest":
        return b.id - a.id
      case "price-low":
        return a.price === "Gratis" ? -1 : b.price === "Gratis" ? 1 : 0
      case "price-high":
        return a.price === "Gratis" ? 1 : b.price === "Gratis" ? -1 : 0
      default:
        return 0
    }
  })

  const container = $("#themesGrid")
  if (!append) {
    container.empty()
  }

  filteredThemes.forEach((theme) => {
    const themeCard = `
            <div class="col-lg-4 col-md-6">
                <div class="theme-card">
                    <img src="${theme.image}" alt="${theme.name}">
                    <div class="p-4">
                        <h5 class="fw-bold mb-2">${theme.name}</h5>
                        <p class="text-muted mb-3">${theme.description}</p>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge bg-primary">${theme.category}</span>
                            <span class="fw-bold text-primary">${theme.price}</span>
                        </div>
                        <div class="d-flex gap-2">
                            <button class="btn btn-outline-primary btn-sm flex-fill" 
                                    onclick="previewTheme(${theme.id}, '${theme.name}', '${theme.image}', '${theme.description}', '${theme.category}', '${theme.price}', '${theme.demo}')">
                                <i class="fas fa-eye me-1"></i>Preview
                            </button>
                            <button class="btn btn-primary btn-sm flex-fill" onclick="useTheme(${theme.id})">
                                <i class="fas fa-check me-1"></i>Pilih
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `
    container.append(themeCard)
  })
}

function previewTheme(id, name, image, description, category, price, demo) {
  $("#previewImage").attr("src", image)
  $("#previewTitle").text(name)
  $("#previewDescription").text(description)
  $("#previewCategory").text(category)
  $("#previewPrice").text(price)
  $("#demoBtn").attr("href", demo)
  $("#useThemeBtn").attr("onclick", `useTheme(${id})`)

  $("#themePreviewModal").modal("show")
}

function useTheme(themeId) {
  // Check if user is logged in
  showAlert("info", "Silakan login terlebih dahulu untuk menggunakan tema.")
  $("#loginModal").modal("show")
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
