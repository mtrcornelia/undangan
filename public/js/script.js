"use client"

$(document).ready(() => {
  // Load popular themes on homepage
  loadPopularThemes()

  // Handle login form
  $("#loginForm").on("submit", (e) => {
    e.preventDefault()
    handleLogin()
  })

  // Handle register form
  $("#registerForm").on("submit", (e) => {
    e.preventDefault()
    handleRegister()
  })

  // Smooth scrolling for anchor links
  $('a[href^="#"]').on("click", function (e) {
    e.preventDefault()
    var target = $(this.getAttribute("href"))
    if (target.length) {
      $("html, body").animate(
        {
          scrollTop: target.offset().top - 80,
        },
        1000,
      )
    }
  })

  // Navbar scroll effect
  $(window).scroll(() => {
    if ($(window).scrollTop() > 50) {
      $(".navbar").addClass("scrolled")
    } else {
      $(".navbar").removeClass("scrolled")
    }
  })
})

function loadPopularThemes() {
  const themes = [
    {
      id: 1,
      name: "Elegant Rose",
      category: "elegant",
      price: "Gratis",
      image: "/placeholder.svg?height=200&width=300",
      popular: true,
    },
    {
      id: 2,
      name: "Modern Minimalist",
      category: "modern",
      price: "Rp 50K",
      image: "/placeholder.svg?height=200&width=300",
      popular: true,
    },
    {
      id: 3,
      name: "Classic Gold",
      category: "classic",
      price: "Rp 75K",
      image: "/placeholder.svg?height=200&width=300",
      popular: true,
    },
  ]

  const container = $("#popularThemes")
  container.empty()

  themes.forEach((theme) => {
    const themeCard = `
            <div class="col-md-4">
                <div class="theme-card">
                    <img src="${theme.image}" alt="${theme.name}">
                    <div class="p-3">
                        <h5 class="fw-bold mb-2">${theme.name}</h5>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge bg-primary">${theme.category}</span>
                            <span class="fw-bold text-primary">${theme.price}</span>
                        </div>
                        <div class="mt-3 d-flex gap-2">
                            <button class="btn btn-outline-primary btn-sm flex-fill" onclick="previewTheme(${theme.id})">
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

function handleLogin() {
  const email = $("#loginEmail").val()
  const password = $("#loginPassword").val()

  // Show loading
  const submitBtn = $('#loginForm button[type="submit"]')
  const originalText = submitBtn.html()
  submitBtn.html('<span class="loading"></span> Masuk...')
  submitBtn.prop("disabled", true)

  // Simulate API call
  setTimeout(() => {
    // Reset button
    submitBtn.html(originalText)
    submitBtn.prop("disabled", false)

    // Close modal and redirect
    $("#loginModal").modal("hide")
    showAlert("success", "Login berhasil! Selamat datang.")

    // Redirect to dashboard
    setTimeout(() => {
      window.location.href = "dashboard.html"
    }, 1000)
  }, 2000)
}

function handleRegister() {
  const name = $("#registerName").val()
  const email = $("#registerEmail").val()
  const password = $("#registerPassword").val()
  const confirmPassword = $("#confirmPassword").val()

  if (password !== confirmPassword) {
    showAlert("danger", "Password dan konfirmasi password tidak sama!")
    return
  }

  // Show loading
  const submitBtn = $('#registerForm button[type="submit"]')
  const originalText = submitBtn.html()
  submitBtn.html('<span class="loading"></span> Mendaftar...')
  submitBtn.prop("disabled", true)

  // Simulate API call
  setTimeout(() => {
    // Reset button
    submitBtn.html(originalText)
    submitBtn.prop("disabled", false)

    // Close modal and show success
    $("#registerModal").modal("hide")
    showAlert("success", "Pendaftaran berhasil! Silakan login.")

    // Open login modal
    setTimeout(() => {
      $("#loginModal").modal("show")
    }, 1000)
  }, 2000)
}

function previewTheme(themeId) {
  // Open theme preview in new window
  window.open("invitation-sample.html", "_blank")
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

  // Auto dismiss after 5 seconds
  setTimeout(() => {
    $(".alert").alert("close")
  }, 5000)
}
