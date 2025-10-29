const $ = require("jquery")

$(document).ready(() => {
  loadInvitations()
})

function loadInvitations() {
  const invitations = [
    {
      id: 1,
      title: "Sarah & Ahmad",
      theme: "Elegant Rose",
      status: "Aktif",
      visitors: 1247,
      rsvp: 89,
      wishes: 156,
      url: "sarah-ahmad",
      image: "/placeholder.svg?height=200&width=300",
    },
    {
      id: 2,
      title: "Dina & Budi",
      theme: "Modern Minimalist",
      status: "Draft",
      visitors: 0,
      rsvp: 0,
      wishes: 0,
      url: "dina-budi",
      image: "/placeholder.svg?height=200&width=300",
    },
    {
      id: 3,
      title: "Maya & Rizki",
      theme: "Classic Gold",
      status: "Aktif",
      visitors: 856,
      rsvp: 67,
      wishes: 98,
      url: "maya-rizki",
      image: "/placeholder.svg?height=200&width=300",
    },
  ]

  const container = $("#invitationsList")
  container.empty()

  invitations.forEach((invitation) => {
    const statusBadge =
      invitation.status === "Aktif" ? "bg-success" : invitation.status === "Draft" ? "bg-warning" : "bg-secondary"

    const invitationCard = `
            <div class="col-lg-4 col-md-6">
                <div class="invitation-card">
                    <img src="${invitation.image}" alt="${invitation.title}" style="height: 200px; object-fit: cover; width: 100%;">
                    <div class="p-3">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h6 class="fw-bold mb-0">${invitation.title}</h6>
                            <span class="badge ${statusBadge}">${invitation.status}</span>
                        </div>
                        <p class="text-muted small mb-2">Tema: ${invitation.theme}</p>
                        <div class="row text-center mb-3">
                            <div class="col-4">
                                <small class="text-muted d-block">Pengunjung</small>
                                <strong>${invitation.visitors}</strong>
                            </div>
                            <div class="col-4">
                                <small class="text-muted d-block">RSVP</small>
                                <strong>${invitation.rsvp}</strong>
                            </div>
                            <div class="col-4">
                                <small class="text-muted d-block">Ucapan</small>
                                <strong>${invitation.wishes}</strong>
                            </div>
                        </div>
                        <div class="d-flex gap-1">
                            <button class="btn btn-outline-primary btn-sm flex-fill" onclick="viewInvitation('${invitation.url}')">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn btn-outline-success btn-sm flex-fill" onclick="editInvitation(${invitation.id})">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-outline-info btn-sm flex-fill" onclick="shareInvitation('${invitation.url}')">
                                <i class="fas fa-share-alt"></i>
                            </button>
                            <button class="btn btn-outline-danger btn-sm flex-fill" onclick="deleteInvitation(${invitation.id})">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `
    container.append(invitationCard)
  })
}

function viewInvitation(url) {
  window.open(`invitation-sample.html`, "_blank")
}

function editInvitation(id) {
  window.location.href = `create-invitation.html?edit=${id}`
}

function shareInvitation(url) {
  $("#shareModal").modal("show")
}

function deleteInvitation(id) {
  if (confirm("Apakah Anda yakin ingin menghapus undangan ini?")) {
    showAlert("success", "Undangan berhasil dihapus.")
    loadInvitations()
  }
}

function copyLink() {
  const linkInput = document.querySelector("#shareModal input")
  linkInput.select()
  document.execCommand("copy")
  showAlert("success", "Link berhasil disalin!")
}

function shareWhatsApp() {
  const url = "https://mengundangmu.com/sarah-ahmad"
  const text = "Hai! Kami mengundang Anda ke pernikahan kami. Lihat undangan digital kami di: "
  window.open(`https://wa.me/?text=${encodeURIComponent(text + url)}`, "_blank")
}

function shareFacebook() {
  const url = "https://mengundangmu.com/sarah-ahmad"
  window.open(`https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(url)}`, "_blank")
}

function shareTwitter() {
  const url = "https://mengundangmu.com/sarah-ahmad"
  const text = "Kami mengundang Anda ke pernikahan kami!"
  window.open(
    `https://twitter.com/intent/tweet?text=${encodeURIComponent(text)}&url=${encodeURIComponent(url)}`,
    "_blank",
  )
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
