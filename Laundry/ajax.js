// Fungsi untuk mengambil data pesanan terbaru secara real-time
function loadOrders() {
    let xhr = new XMLHttpRequest();
    xhr.open("GET", "backend/get_orders.php", true);
    xhr.onload = function() {
        if (this.status == 200) {
            document.getElementById('orderStatus').innerHTML = this.responseText;
        }
    }
    xhr.send();
}

// Fungsi untuk mengirim pesanan baru
function sendOrder(event) {
    event.preventDefault(); // Mencegah form reload halaman
    
    let service = document.getElementById('service').value;
    let xhr = new XMLHttpRequest();
    xhr.open("POST", "backend/process_order.php", true);
    xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    
    xhr.onload = function() {
        if (this.status == 200) {
            alert("Pesanan berhasil dibuat!");
            loadOrders(); // Refresh tabel pesanan
        }
    }
    xhr.send("service=" + service);
}

// Fungsi untuk mengambil chat
function loadChat() {
    let xhr = new XMLHttpRequest();
    xhr.open("GET", "backend/get_chat.php", true);
    xhr.onload = function() {
        if (this.status == 200) {
            let chatBox = document.getElementById('chatBox');
            chatBox.innerHTML = this.responseText;
            // Auto scroll ke bawah
            chatBox.scrollTop = chatBox.scrollHeight;
        }
    }
    xhr.send();
}

// Fungsi untuk mengirim chat
function sendChat() {
    let msg = document.getElementById('chatInput').value;
    if(msg == "") return;

    let xhr = new XMLHttpRequest();
    xhr.open("POST", "backend/send_chat.php", true);
    xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    
    xhr.onload = function() {
        if (this.status == 200) {
            document.getElementById('chatInput').value = ''; // Kosongkan input
            loadChat(); // Refresh chat
        }
    }
    xhr.send("msg=" + msg);
}

// Jalankan fungsi saat halaman dimuat
window.onload = function() {
    loadOrders();
    loadChat();
    // Cek chat baru setiap 3 detik (polling)
    setInterval(loadChat, 3000); 
};