document.addEventListener('DOMContentLoaded', function() {
    
    // 1. Image Gallery Logic
    const mainImage = document.getElementById('main-image');
    const thumbnails = document.querySelectorAll('.thumbnail');
    
    thumbnails.forEach(thumb => {
        thumb.addEventListener('click', function() {
            // Update Main Image
            const newSrc = this.getAttribute('src');
            
            // Fade effect
            mainImage.style.opacity = '0';
            
            setTimeout(() => {
                mainImage.src = newSrc;
                mainImage.style.opacity = '1';
            }, 200);
            
            // Update Active State
            thumbnails.forEach(t => t.classList.remove('active'));
            this.classList.add('active');
        });
    });

    // 2. Quantity Logic
    const qtyInput = document.getElementById('qty-input');
    const btnMinus = document.querySelector('.btn-minus');
    const btnPlus = document.querySelector('.btn-plus');
    
    btnMinus.addEventListener('click', () => {
        let val = parseInt(qtyInput.value);
        if (val > 1) {
            qtyInput.value = val - 1;
        }
    });
    
    btnPlus.addEventListener('click', () => {
        let val = parseInt(qtyInput.value);
        if (val < 20) { // Limit max quantity
            qtyInput.value = val + 1;
        }
    });

    // 3. Size Selection Logic
    const sizeBtns = document.querySelectorAll('.size-btn');
    const priceDisplay = document.getElementById('price-display');
    const basePrice = parseInt(priceDisplay.getAttribute('data-base-price'));
    
    sizeBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            // Remove active class from all
            sizeBtns.forEach(b => b.classList.remove('active'));
            // Add active to clicked
            this.classList.add('active');
            
            // Update Price based on size
            const newPrice = parseInt(this.getAttribute('data-price'));
            
            // Update Display
            // Format currency: 350000 -> 350.000đ
            priceDisplay.textContent = new Intl.NumberFormat('vi-VN').format(newPrice) + 'đ';
            
            // Update hidden input if needed for form submission
            // document.getElementById('selected-size').value = this.innerText;
        });
    });

    // 4. Tabs Logic
    const tabBtns = document.querySelectorAll('.tab-btn');
    const tabContents = document.querySelectorAll('.tab-content');
    
    tabBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const targetId = this.getAttribute('data-tab');
            
            // Remove active
            tabBtns.forEach(b => b.classList.remove('active'));
            tabContents.forEach(c => c.classList.remove('active'));
            
            // Add active
            this.classList.add('active');
            document.getElementById(targetId).classList.add('active');
        });
    });

    // 5. Add to Cart Animation
    const addToCartBtn = document.querySelector('.btn-add-cart');
    
    addToCartBtn.addEventListener('click', function(e) {
        // Prevent default only if it's an anchor, but here it's likely a button in a form
        // If ajax, prevent default.
        e.preventDefault(); 
        
        const originalText = this.innerHTML;
        this.innerHTML = '<i class="fas fa-check"></i> Đã thêm vào giỏ';
        this.style.background = '#4CAF50';
        
        // Show notification (Mockup)
        alert("Đã thêm sản phẩm vào giỏ hàng thành công!");
        
        // Revert style after 2 seconds
        setTimeout(() => {
            this.innerHTML = originalText;
            this.style.background = '';
        }, 2000);
    });

});
