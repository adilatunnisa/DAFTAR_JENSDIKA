document.getElementById("formDaftar").addEventListener("submit", function (e) {
e.preventDefault();
  const nama    = document.getElementById("nama").value;
  const hp      = document.getElementById("hp").value;
  const jurusan = document.getElementById("jurusan").value;

  const formData = new FormData();
  formData.append("nama", nama);
  formData.append("hp", hp);
  formData.append("jurusan", jurusan);

    fetch("", {
      method: "POST",
      body: formData
      })
      .then(response => response.text())
      .then(result => {
        const [status, message] = result.split("|");
        if (status === "sukses") {
          alert("Terima kasih " + message + ", kamu telah bergabung!");
          document.getElementById("formDaftar").reset();
        } else {
          alert(message);
        }
      })
    .catch(error => {
    alert("Terjadi kesalahan koneksi.");
    console.error("Error:", error);
  });
});