// Import jQuery
const $ = require("jquery")

$(document).ready(() => {
  // Music control
  const music = $("#backgroundMusic")[0]
  const musicToggle = $("#musicToggle")
  let isPlaying = false

  musicToggle.on("click", function () {
    if (isPlaying) {
      music.pause()
      $(this).html('<i class="fas fa-music"></i>')
      isPlaying = false
    } else {
      music.play()
      $(this).html('<i class="fas fa-pause"></i>')
      isPlaying = true
    }
  })

  // Open invitation
  $("#openInvitation").on("click", () => {
    $(".cover-section").fadeOut(1000)
    $("#mainInvitation").fadeIn(1000)

    // Auto play music
    setTimeout(() => {
      music.play()
      musicToggle.html('<i class="fas fa-pause"></i>')
      isPlaying = true
    }, 1000)
  })

  // RSVP Form
  $("#rsvpForm").on("submit", (e) => {
    e.preventDefault()
    handleRSVP()
  })

  // Wishes Form
  $("#wishesForm").on("submit", (e) => {
    e.preventDefault()
    handleWishes()
  })

  // Load existing wishes
  loadWishes()

  // Gallery lightbox
  $(".gallery-img").on("click", function () {
    const src = $(this).attr("src")
    showLightbox(src)
  })
})

function handleRSVP() {
  const formData = {
    name: $('input[name="guestName"]').val(),
    attendance: $('select[name="attendance"]').val(),
    guestCount: $('select[name="guestCount"]').val(),
  }

  // Show loading
  const submitBtn = $('#rsvpForm button[type="submit"]')
  const originalText = submitBtn.html()
  submitBtn.html('<span class="loading"></span> Mengirim...')
  submitBtn.prop("disabled", true)

  // Simulate API call
  setTimeout(() => {
    // Reset button
    submitBtn.html(originalText)
    submitBtn.prop("disabled", false)

    // Reset form
    $("#rsvpForm")[0].reset()

    showAlert("success", "Terima kasih! Konfirmasi kehadiran Anda telah diterima.")
  }, 2000)
}

function handleWishes() {
  const formData = {
    name: $('input[name="senderName"]').val(),
    message: $('textarea[name="message"]').val(),
  }

  // Show loading
  const submitBtn = $('#wishesForm button[type="submit"]')
  const originalText = submitBtn.html()
  submitBtn.html('<span class="loading"></span> Mengirim...')
  submitBtn.prop("disabled", true)

  // Simulate API call
  setTimeout(() => {
    // Reset button
    submitBtn.html(originalText)
    submitBtn.prop("disabled", false)

    // Reset form
    $("#wishesForm")[0].reset()

    // Add new wish to list
    addWishToList(formData.name, formData.message)

    showAlert("success", "Terima kasih! Ucapan Anda telah dikirim.")
  }, 2000)
}

function loadWishes() {
  const wishes = [
    {
      name: "Keluarga Besar Hartono",
      message:
        "Selamat menempuh hidup baru! Semoga menjadi keluarga yang sakinah, mawaddah, warahmah. Barakallahu lakuma wa baraka alaikuma wa jama'a bainakuma fi khair.",
    },
    {
      name: "Teman Kuliah",
      message:
        "Akhirnya kalian menikah juga! Selamat ya, semoga langgeng sampai kakek nenek. Jangan lupa undang-undang kalau ada acara lagi hehe.",
    },
    {
      name: "Keluarga Suryanto",
      message:
        "Selamat untuk Sarah dan Ahmad. Semoga pernikahan kalian diberkahi Allah SWT dan menjadi keluarga yang harmonis.",
    },
  ]

  const container = $("#wishesList")
  container.empty()

  wishes.forEach((wish) => {
    addWishToList(wish.name, wish.message)
  })
}

function addWishToList(name, message) {
  const wishHtml = `
        <div class="wish-item fade-in">
            <div class="wish-sender">${name}</div>
            <div class="wish-message">${message}</div>
        </div>
    `

  $("#wishesList").prepend(wishHtml)
}

function showLightbox(src) {
  const lightboxHtml = `
        <div class="lightbox-overlay" onclick="closeLightbox()">
            <div class="lightbox-content">
                <img src="${src}" alt="Gallery Image" class="img-fluid">
                <button class="lightbox-close" onclick="closeLightbox()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
    `

  $("body").append(lightboxHtml)
  $(".lightbox-overlay").fadeIn(300)
}

function closeLightbox() {
  $(".lightbox-overlay").fadeOut(300, function () {
    $(this).remove()
  })
}

function showAlert(type, message) {
  const alertHtml = `
        <div class="alert alert-${type} alert-dismissible fade show position-fixed" 
             style="top: 20px; right: 20px; z-index: 9999; min-width: 300px;" role="alert">
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `

  $("body").append(alertHtml)

  setTimeout(() => {
    $(".alert").alert("close")
  }, 5000)
}

// Add lightbox CSS
const lightboxCSS = `
<style>
.lightbox-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.9);
    z-index: 9999;
    display: none;
    align-items: center;
    justify-content: center;
}

.lightbox-content {
    position: relative;
    max-width: 90%;
    max-height: 90%;
}

.lightbox-content img {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
}

.lightbox-close {
    position: absolute;
    top: -40px;
    right: 0;
    background: none;
    border: none;
    color: white;
    font-size: 1.5rem;
    cursor: pointer;
    padding: 10px;
}

.lightbox-close:hover {
    color: #ccc;
}
</style>
`

$("head").append(lightboxCSS)
