// Mock Database 20 Produk Jaket Trip
const products = [
    { id: 1, title: "Alpha Waterproof Parka", category: "Adventure", price: 450000, img: "https://images.unsplash.com/photo-1544923246-77307dd654cb?auto=format&fit=crop&w=500&q=80" },
    { id: 2, title: "Urban Explorer Windbreaker", category: "Casual", price: 320000, img: "https://images.unsplash.com/photo-1551028719-00167b16eac5?auto=format&fit=crop&w=500&q=80" },
    { id: 3, title: "Himalaya Down Jacket", category: "Winter", price: 850000, img: "https://images.unsplash.com/photo-1604645511471-3bf9ee119e7e?auto=format&fit=crop&w=500&q=80" },
    { id: 4, title: "Summit Series Gore-Tex", category: "Adventure", price: 950000, img: "https://images.unsplash.com/photo-1548883354-7622d03aca27?auto=format&fit=crop&w=500&q=80" },
    { id: 5, title: "Classic Denim Travel Jacket", category: "Casual", price: 280000, img: "https://images.unsplash.com/photo-1576995853123-5a10305d93c0?auto=format&fit=crop&w=500&q=80" },
    { id: 6, title: "Arctic Puffer Coat", category: "Winter", price: 790000, img: "https://images.unsplash.com/photo-1539571696357-5a69c17a67c6?auto=format&fit=crop&w=500&q=80" },
    { id: 7, title: "Nomad Fleece Hoodie", category: "Casual", price: 240000, img: "https://images.unsplash.com/photo-1620799140408-edc6dcb6d633?auto=format&fit=crop&w=500&q=80" },
    { id: 8, title: "Vanguard Rain Shell", category: "Adventure", price: 380000, img: "https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=500&q=80" },
    { id: 9, title: "Siberian Thermal Bomber", category: "Winter", price: 680000, img: "https://images.unsplash.com/photo-1591047139829-d91aecb6caea?auto=format&fit=crop&w=500&q=80" },
    { id: 10, title: "Outback Leather Utility", category: "Casual", price: 650000, img: "https://images.unsplash.com/photo-1521223890158-f9f7c3d5d504?auto=format&fit=crop&w=500&q=80" },
    { id: 11, title: "Trekker Hybrid Softshell", category: "Adventure", price: 420000, img: "https://images.unsplash.com/photo-1508440767412-59e25ccce6b6?auto=format&fit=crop&w=500&q=80" },
    { id: 12, title: "Nordic Wool Overcoat", category: "Winter", price: 890000, img: "https://images.unsplash.com/photo-1544022613-e87ca75a784a?auto=format&fit=crop&w=500&q=80" },
    { id: 13, title: "Lite-Weight Packable Anorak", category: "Casual", price: 290000, img: "https://images.unsplash.com/photo-1548883354-7622d03aca27?auto=format&fit=crop&w=500&q=80" },
    { id: 14, title: "Alpine Mountaineering Pro", category: "Adventure", price: 1100000, img: "https://images.unsplash.com/photo-1608248597481-496100c8c836?auto=format&fit=crop&w=500&q=80" },
    { id: 15, title: "Voyager Multi-pocket Vest", category: "Casual", price: 260000, img: "https://images.unsplash.com/photo-1614975058789-41316d0e2e9c?auto=format&fit=crop&w=500&q=80" },
    { id: 16, title: "Tundra Insulated Jacket", category: "Winter", price: 720000, img: "https://images.unsplash.com/photo-1545594946-a21f8753a39e?auto=format&fit=crop&w=500&q=80" },
    { id: 17, title: "StormRider Heavy Canvas", category: "Adventure", price: 480000, img: "https://images.unsplash.com/photo-1507679799987-c73779587ccf?auto=format&fit=crop&w=500&q=80" },
    { id: 18, title: "Metro Harrington Jacket", category: "Casual", price: 350000, img: "https://images.unsplash.com/photo-1617137984095-74e4e5e3613f?auto=format&fit=crop&w=500&q=80" },
    { id: 19, title: "Glacier Peak Parka", category: "Winter", price: 820000, img: "https://images.unsplash.com/photo-1559551345-2b9c51cd3c6b?auto=format&fit=crop&w=500&q=80" },
    { id: 20, title: "Equator Wind Defender", category: "Adventure", price: 310000, img: "https://images.unsplash.com/photo-1485230895905-ec40ba36b9bc?auto=format&fit=crop&w=500&q=80" }
];

let cart = [];

// Format Number to Rupiah
function formatRupiah(number) {
    return new Intl.NumberFormat("id-ID", {
        style: "currency",
        currency: "IDR",
        minimumFractionDigits: 0
    }).format(number);
}

// Render Products to Grid
function renderProducts(productsList) {
    const grid = document.getElementById('products-grid');
    grid.innerHTML = '';
    
    productsList.forEach(product => {
        const card = document.createElement('div');
        card.className = 'product-card';
        card.innerHTML = `
            <img src="${product.img}" alt="${product.title}" class="product-img">
            <div class="product-info">
                <div>
                    <p class="product-category">${product.category}</p>
                    <h3 class="product-title">${product.title}</h3>
                </div>
                <div>
                    <p class="product-price">${formatRupiah(product.price)}</p>
                    <button class="btn" style="width: 100%;" onclick="addToCart(${product.id})">Tambah ke Keranjang</button>
                </div>
            </div>
        `;
        grid.appendChild(card);
    });
}

// Filter Category
function filterCategory(category) {
    // Update button active states
    const buttons = document.querySelectorAll('.filter-btn');
    buttons.forEach(btn => btn.classList.remove('active'));
    event.target.classList.add('active');

    if (category === 'all') {
        renderProducts(products);
    } else {
        const filtered = products.filter(p => p.category === category);
        renderProducts(filtered);
    }
}

// Cart Mechanics
function toggleCart() {
    const sidebar = document.getElementById('cart-sidebar');
    sidebar.classList.toggle('open');
}

function addToCart(id) {
    const product = products.find(p => p.id === id);
    cart.push(product);
    updateCartUI();
}

function removeFromCart(index) {
    cart.splice(index, 1);
    updateCartUI();
}

function updateCartUI() {
    // Count Update
    document.getElementById('cart-count').innerText = cart.length;

    // Items List Update
    const cartItemsContainer = document.getElementById('cart-items');
    cartItemsContainer.innerHTML = '';

    let total = 0;
    cart.forEach((item, index) => {
        total += item.price;
        const itemEl = document.createElement('div');
        itemEl.className = 'cart-item';
        itemEl.innerHTML = `
            <div class="cart-item-info">
                <h5>${item.title}</h5>
                <p>${formatRupiah(item.price)}</p>
            </div>
            <button class="remove-btn" onclick="removeFromCart(${index})">Hapus</button>
        `;
        cartItemsContainer.appendChild(itemEl);
    });

    // Total Update
    document.getElementById('cart-total').innerText = formatRupiah(total);
}

function checkout() {
    if (cart.length === 0) {
        alert("Keranjang belanja Anda kosong!");
        return;
    }
    
    let message = "Halo TripJacket, saya ingin memesan produk berikut:\n\n";
    cart.forEach((item, i) => {
        message += `${i+1}. ${item.title} - ${formatRupiah(item.price)}\n`;
    });
    
    const total = cart.reduce((sum, item) => sum + item.price, 0);
    message += `\nTotal: ${formatRupiah(total)}`;
    
    const encodedMessage = encodeURIComponent(message);
    window.open(`https://wa.me/628123456789?text=${encodedMessage}`, '_blank');
}

// Initial Run
window.onload = () => {
    renderProducts(products);
};
