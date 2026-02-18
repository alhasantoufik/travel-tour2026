
<div class="bg-gray-100">

    <div class="container mx-auto p-4">
        <div class="flex flex-col md:flex-row gap-4">
            <!-- Sidebar -->
            <aside class="w-full md:w-1/4 bg-white p-4 shadow rounded">
                <h2 class="text-lg font-semibold mb-3">Filters</h2>
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium">Search</label>
                    <input type="text" class="w-full border p-2 rounded mt-1" placeholder="Search products...">
                </div>


                <div class="mb-4">
                    <h3 class="text-gray-700 font-medium">Categories</h3>
                    <ul class="text-sm text-gray-600">
                        <li><input type="checkbox" class="mr-2"> All Products</li>
                        <li><input type="checkbox" class="mr-2"> Yarn</li>
                        <li><input type="checkbox" class="mr-2"> Fabrics</li>
                        <li><input type="checkbox" class="mr-2"> Garments</li>
                        <li><input type="checkbox" class="mr-2"> Home Textile</li>
                    </ul>
                </div>
                <button class="w-full bg-[#c4a484] text-white py-2 rounded">Apply Filters</button>
            </aside>

            <!-- Book Grid -->
            <main class="w-full md:w-3/4">
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
                    <div class="bg-white p-3 shadow rounded transform transition duration-300 hover:scale-105 hover:shadow-lg group relative cursor-pointer">
                        <!-- Quick Actions Buttons (Visible only on hover) -->
                        <div class="absolute top-3 right-3 quick-actions flex gap-2 opacity-0 group-hover:opacity-100 transition-opacity duration-300 mt-2 mr-2">
                            <a href="{{ route('product-detail') }}">
                                <button class="bg-white p-2 rounded-full shadow-lg">
                                    <i data-lucide="eye" class="h-4 w-4"></i>
                                </button>
                            </a>

                        </div>

                        <img src="https://templatekit.jegtheme.com/textilery/wp-content/uploads/sites/122/2021/07/textile-shop-e1627088637487.jpg" alt="Book Cover" class="w-full rounded">
                        <h3 class="text-lg font-medium mt-2 hover:text-blue-500 transition">Product Title</h3>
                        <p class="text-xs text-gray-500">Category Name</p>
                        <p class="text-red-500 text-sm font-bold mt-1">264.00৳</p>
                        <a href="{{ route('product-detail') }}" >
                            <button  class="w-full bg-[#c4a484] text-white py-2 rounded-full hover:bg-[#b39476] transition-colors flex items-center justify-center gap-2 mt-2">

                                See details
                            </button>
                        </a>

                    </div>
                    <div class="bg-white p-3 shadow rounded transform transition duration-300 hover:scale-105 hover:shadow-lg group relative cursor-pointer">
                        <!-- Quick Actions Buttons (Visible only on hover) -->
                        <div class="absolute top-3 right-3 quick-actions flex gap-2 opacity-0 group-hover:opacity-100 transition-opacity duration-300 mt-2 mr-2">
                            <a href="{{ route('product-detail') }}">
                                <button class="bg-white p-2 rounded-full shadow-lg">
                                    <i data-lucide="eye" class="h-4 w-4"></i>
                                </button>
                            </a>

                        </div>

                        <img src="https://templatekit.jegtheme.com/textilery/wp-content/uploads/sites/122/2021/07/textile-shop-e1627088637487.jpg" alt="Book Cover" class="w-full rounded">
                        <h3 class="text-lg font-medium mt-2 hover:text-blue-500 transition">Product Title</h3>
                        <p class="text-xs text-gray-500">Category Name</p>
                        <p class="text-red-500 text-sm font-bold mt-1">264.00৳</p>
                        <a href="{{ route('product-detail') }}" >
                            <button  class="w-full bg-[#c4a484] text-white py-2 rounded-full hover:bg-[#b39476] transition-colors flex items-center justify-center gap-2 mt-2">

                                See details
                            </button>
                        </a>

                    </div>
                    <div class="bg-white p-3 shadow rounded transform transition duration-300 hover:scale-105 hover:shadow-lg group relative cursor-pointer">
                        <!-- Quick Actions Buttons (Visible only on hover) -->
                        <div class="absolute top-3 right-3 quick-actions flex gap-2 opacity-0 group-hover:opacity-100 transition-opacity duration-300 mt-2 mr-2">
                            <a href="{{ route('product-detail') }}">
                                <button class="bg-white p-2 rounded-full shadow-lg">
                                    <i data-lucide="eye" class="h-4 w-4"></i>
                                </button>
                            </a>

                        </div>

                        <img src="https://templatekit.jegtheme.com/textilery/wp-content/uploads/sites/122/2021/07/textile-shop-e1627088637487.jpg" alt="Book Cover" class="w-full rounded">
                        <h3 class="text-lg font-medium mt-2 hover:text-blue-500 transition">Product Title</h3>
                        <p class="text-xs text-gray-500">Category Name</p>
                        <p class="text-red-500 text-sm font-bold mt-1">264.00৳</p>
                        <a href="{{ route('product-detail') }}" >
                            <button  class="w-full bg-[#c4a484] text-white py-2 rounded-full hover:bg-[#b39476] transition-colors flex items-center justify-center gap-2 mt-2">

                                See details
                            </button>
                        </a>

                    </div>
                    <div class="bg-white p-3 shadow rounded transform transition duration-300 hover:scale-105 hover:shadow-lg group relative cursor-pointer">
                        <!-- Quick Actions Buttons (Visible only on hover) -->
                        <div class="absolute top-3 right-3 quick-actions flex gap-2 opacity-0 group-hover:opacity-100 transition-opacity duration-300 mt-2 mr-2">
                            <a href="./productDetails.php">
                                <button class="bg-white p-2 rounded-full shadow-lg">
                                    <i data-lucide="eye" class="h-4 w-4"></i>
                                </button>
                            </a>

                        </div>

                        <img src="https://templatekit.jegtheme.com/textilery/wp-content/uploads/sites/122/2021/07/textile-shop-e1627088637487.jpg" alt="Book Cover" class="w-full rounded">
                        <h3 class="text-lg font-medium mt-2 hover:text-blue-500 transition">Product Title</h3>
                        <p class="text-xs text-gray-500">Category Name</p>
                        <p class="text-red-500 text-sm font-bold mt-1">264.00৳</p>
                        <a href="./productDetails.php" >
                            <button  class="w-full bg-[#c4a484] text-white py-2 rounded-full hover:bg-[#b39476] transition-colors flex items-center justify-center gap-2 mt-2">

                                See details
                            </button>
                        </a>

                    </div>
                    <div class="bg-white p-3 shadow rounded transform transition duration-300 hover:scale-105 hover:shadow-lg group relative cursor-pointer">
                        <!-- Quick Actions Buttons (Visible only on hover) -->
                        <div class="absolute top-3 right-3 quick-actions flex gap-2 opacity-0 group-hover:opacity-100 transition-opacity duration-300 mt-2 mr-2">
                            <a href="./productDetails.php">
                                <button class="bg-white p-2 rounded-full shadow-lg">
                                    <i data-lucide="eye" class="h-4 w-4"></i>
                                </button>
                            </a>

                        </div>

                        <img src="https://templatekit.jegtheme.com/textilery/wp-content/uploads/sites/122/2021/07/textile-shop-e1627088637487.jpg" alt="Book Cover" class="w-full rounded">
                        <h3 class="text-lg font-medium mt-2 hover:text-blue-500 transition">Product Title</h3>
                        <p class="text-xs text-gray-500">Category Name</p>
                        <p class="text-red-500 text-sm font-bold mt-1">264.00৳</p>
                        <a href="./productDetails.php" >
                            <button  class="w-full bg-[#c4a484] text-white py-2 rounded-full hover:bg-[#b39476] transition-colors flex items-center justify-center gap-2 mt-2">

                                See details
                            </button>
                        </a>

                    </div>
                    <div class="bg-white p-3 shadow rounded transform transition duration-300 hover:scale-105 hover:shadow-lg group relative cursor-pointer">
                        <!-- Quick Actions Buttons (Visible only on hover) -->
                        <div class="absolute top-3 right-3 quick-actions flex gap-2 opacity-0 group-hover:opacity-100 transition-opacity duration-300 mt-2 mr-2">
                            <a href="./productDetails.php">
                                <button class="bg-white p-2 rounded-full shadow-lg">
                                    <i data-lucide="eye" class="h-4 w-4"></i>
                                </button>
                            </a>

                        </div>

                        <img src="https://templatekit.jegtheme.com/textilery/wp-content/uploads/sites/122/2021/07/textile-shop-e1627088637487.jpg" alt="Book Cover" class="w-full rounded">
                        <h3 class="text-lg font-medium mt-2 hover:text-blue-500 transition">Product Title</h3>
                        <p class="text-xs text-gray-500">Category Name</p>
                        <p class="text-red-500 text-sm font-bold mt-1">264.00৳</p>
                        <a href="./productDetails.php" >
                            <button  class="w-full bg-[#c4a484] text-white py-2 rounded-full hover:bg-[#b39476] transition-colors flex items-center justify-center gap-2 mt-2">

                                See details
                            </button>
                        </a>

                    </div>
                    <div class="bg-white p-3 shadow rounded transform transition duration-300 hover:scale-105 hover:shadow-lg group relative cursor-pointer">
                        <!-- Quick Actions Buttons (Visible only on hover) -->
                        <div class="absolute top-3 right-3 quick-actions flex gap-2 opacity-0 group-hover:opacity-100 transition-opacity duration-300 mt-2 mr-2">
                            <a href="./productDetails.php">
                                <button class="bg-white p-2 rounded-full shadow-lg">
                                    <i data-lucide="eye" class="h-4 w-4"></i>
                                </button>
                            </a>

                        </div>

                        <img src="https://templatekit.jegtheme.com/textilery/wp-content/uploads/sites/122/2021/07/textile-shop-e1627088637487.jpg" alt="Book Cover" class="w-full rounded">
                        <h3 class="text-lg font-medium mt-2 hover:text-blue-500 transition">Product Title</h3>
                        <p class="text-xs text-gray-500">Category Name</p>
                        <p class="text-red-500 text-sm font-bold mt-1">264.00৳</p>
                        <a href="./productDetails.php" >
                            <button  class="w-full bg-[#c4a484] text-white py-2 rounded-full hover:bg-[#b39476] transition-colors flex items-center justify-center gap-2 mt-2">

                                See details
                            </button>
                        </a>

                    </div>
                    <div class="bg-white p-3 shadow rounded transform transition duration-300 hover:scale-105 hover:shadow-lg group relative cursor-pointer">
                        <!-- Quick Actions Buttons (Visible only on hover) -->
                        <div class="absolute top-3 right-3 quick-actions flex gap-2 opacity-0 group-hover:opacity-100 transition-opacity duration-300 mt-2 mr-2">
                            <a href="./productDetails.php">
                                <button class="bg-white p-2 rounded-full shadow-lg">
                                    <i data-lucide="eye" class="h-4 w-4"></i>
                                </button>
                            </a>

                        </div>

                        <img src="https://templatekit.jegtheme.com/textilery/wp-content/uploads/sites/122/2021/07/textile-shop-e1627088637487.jpg" alt="Book Cover" class="w-full rounded">
                        <h3 class="text-lg font-medium mt-2 hover:text-blue-500 transition">Product Title</h3>
                        <p class="text-xs text-gray-500">Category Name</p>
                        <p class="text-red-500 text-sm font-bold mt-1">264.00৳</p>
                        <a href="./productDetails.php" >
                            <button  class="w-full bg-[#c4a484] text-white py-2 rounded-full hover:bg-[#b39476] transition-colors flex items-center justify-center gap-2 mt-2">

                                See details
                            </button>
                        </a>

                    </div>
                    <div class="bg-white p-3 shadow rounded transform transition duration-300 hover:scale-105 hover:shadow-lg group relative cursor-pointer">
                        <!-- Quick Actions Buttons (Visible only on hover) -->
                        <div class="absolute top-3 right-3 quick-actions flex gap-2 opacity-0 group-hover:opacity-100 transition-opacity duration-300 mt-2 mr-2">
                            <a href="./productDetails.php">
                                <button class="bg-white p-2 rounded-full shadow-lg">
                                    <i data-lucide="eye" class="h-4 w-4"></i>
                                </button>
                            </a>

                        </div>

                        <img src="https://templatekit.jegtheme.com/textilery/wp-content/uploads/sites/122/2021/07/textile-shop-e1627088637487.jpg" alt="Book Cover" class="w-full rounded">
                        <h3 class="text-lg font-medium mt-2 hover:text-blue-500 transition">Product Title</h3>
                        <p class="text-xs text-gray-500">Category Name</p>
                        <p class="text-red-500 text-sm font-bold mt-1">264.00৳</p>
                        <a href="./productDetails.php" >
                            <button  class="w-full bg-[#c4a484] text-white py-2 rounded-full hover:bg-[#b39476] transition-colors flex items-center justify-center gap-2 mt-2">

                                See details
                            </button>
                        </a>

                    </div>
                    <div class="bg-white p-3 shadow rounded transform transition duration-300 hover:scale-105 hover:shadow-lg group relative cursor-pointer">
                        <!-- Quick Actions Buttons (Visible only on hover) -->
                        <div class="absolute top-3 right-3 quick-actions flex gap-2 opacity-0 group-hover:opacity-100 transition-opacity duration-300 mt-2 mr-2">
                            <a href="./productDetails.php">
                                <button class="bg-white p-2 rounded-full shadow-lg">
                                    <i data-lucide="eye" class="h-4 w-4"></i>
                                </button>
                            </a>

                        </div>

                        <img src="https://templatekit.jegtheme.com/textilery/wp-content/uploads/sites/122/2021/07/textile-shop-e1627088637487.jpg" alt="Book Cover" class="w-full rounded">
                        <h3 class="text-lg font-medium mt-2 hover:text-blue-500 transition">Product Title</h3>
                        <p class="text-xs text-gray-500">Category Name</p>
                        <p class="text-red-500 text-sm font-bold mt-1">264.00৳</p>
                        <a href="./productDetails.php" >
                            <button  class="w-full bg-[#c4a484] text-white py-2 rounded-full hover:bg-[#b39476] transition-colors flex items-center justify-center gap-2 mt-2">

                                See details
                            </button>
                        </a>

                    </div>
                    <div class="bg-white p-3 shadow rounded transform transition duration-300 hover:scale-105 hover:shadow-lg group relative cursor-pointer">
                        <!-- Quick Actions Buttons (Visible only on hover) -->
                        <div class="absolute top-3 right-3 quick-actions flex gap-2 opacity-0 group-hover:opacity-100 transition-opacity duration-300 mt-2 mr-2">
                            <a href="./productDetails.php">
                                <button class="bg-white p-2 rounded-full shadow-lg">
                                    <i data-lucide="eye" class="h-4 w-4"></i>
                                </button>
                            </a>

                        </div>

                        <img src="https://templatekit.jegtheme.com/textilery/wp-content/uploads/sites/122/2021/07/textile-shop-e1627088637487.jpg" alt="Book Cover" class="w-full rounded">
                        <h3 class="text-lg font-medium mt-2 hover:text-blue-500 transition">Product Title</h3>
                        <p class="text-xs text-gray-500">Category Name</p>
                        <p class="text-red-500 text-sm font-bold mt-1">264.00৳</p>
                        <a href="./productDetails.php" >
                            <button  class="w-full bg-[#c4a484] text-white py-2 rounded-full hover:bg-[#b39476] transition-colors flex items-center justify-center gap-2 mt-2">

                                See details
                            </button>
                        </a>

                    </div>
                    <div class="bg-white p-3 shadow rounded transform transition duration-300 hover:scale-105 hover:shadow-lg group relative cursor-pointer">
                        <!-- Quick Actions Buttons (Visible only on hover) -->
                        <div class="absolute top-3 right-3 quick-actions flex gap-2 opacity-0 group-hover:opacity-100 transition-opacity duration-300 mt-2 mr-2">
                            <a href="./productDetails.php">
                                <button class="bg-white p-2 rounded-full shadow-lg">
                                    <i data-lucide="eye" class="h-4 w-4"></i>
                                </button>
                            </a>

                        </div>

                        <img src="https://templatekit.jegtheme.com/textilery/wp-content/uploads/sites/122/2021/07/textile-shop-e1627088637487.jpg" alt="Book Cover" class="w-full rounded">
                        <h3 class="text-lg font-medium mt-2 hover:text-blue-500 transition">Product Title</h3>
                        <p class="text-xs text-gray-500">Category Name</p>
                        <p class="text-red-500 text-sm font-bold mt-1">264.00৳</p>
                        <a href="./productDetails.php" >
                            <button  class="w-full bg-[#c4a484] text-white py-2 rounded-full hover:bg-[#b39476] transition-colors flex items-center justify-center gap-2 mt-2">
                                See details
                            </button>
                        </a>
                    </div>
                </div>

            </main>
        </div>
    </div>

</div>
<script>
    const minRange = document.getElementById("minPrice");
    const maxRange = document.getElementById("maxPrice");
    const minPriceLabel = document.getElementById("minPriceLabel");
    const maxPriceLabel = document.getElementById("maxPriceLabel");
    const minPriceInput = document.getElementById("minPriceInput");
    const maxPriceInput = document.getElementById("maxPriceInput");
    const sliderTrack = document.getElementById("sliderTrack");
    const minThumb = document.getElementById("minThumb");
    const maxThumb = document.getElementById("maxThumb");

    function updateSlider() {
        let minValue = parseInt(minRange.value);
        let maxValue = parseInt(maxRange.value);

        if (maxValue - minValue < 50) {
            if (event.target === minRange) {
                minRange.value = maxValue - 50;
            } else {
                maxRange.value = minValue + 50;
            }
        }

        minValue = parseInt(minRange.value);
        maxValue = parseInt(maxRange.value);

        minPriceLabel.textContent = `৳${minValue}`;
        maxPriceLabel.textContent = `৳${maxValue}`;
        minPriceInput.value = minValue;
        maxPriceInput.value = maxValue;

        const minPercent = ((minValue - 25) / (4000 - 25)) * 100;
        const maxPercent = ((maxValue - 25) / (4000 - 25)) * 100;

        sliderTrack.style.left = `${minPercent}%`;
        sliderTrack.style.right = `${100 - maxPercent}%`;
        minThumb.style.left = `${minPercent}%`;
        maxThumb.style.left = `${maxPercent}%`;
    }

    function dragElement(element, rangeInput) {
        let startX, startValue;

        element.addEventListener("mousedown", (e) => {
            startX = e.clientX;
            startValue = parseInt(rangeInput.value);
            document.addEventListener("mousemove", onMouseMove);
            document.addEventListener("mouseup", onMouseUp);
        });

        function onMouseMove(e) {
            let diff = Math.round(((e.clientX - startX) / sliderTrack.offsetWidth) * (4000 - 25));
            rangeInput.value = Math.min(4000, Math.max(25, startValue + diff));
            updateSlider();
        }

        function onMouseUp() {
            document.removeEventListener("mousemove", onMouseMove);
            document.removeEventListener("mouseup", onMouseUp);
        }
    }

    function setStepSize(step) {
        minRange.step = step;
        maxRange.step = step;
    }

    minRange.addEventListener("input", updateSlider);
    maxRange.addEventListener("input", updateSlider);
    minPriceInput.addEventListener("input", function () {
        minRange.value = this.value;
        updateSlider();
    });
    maxPriceInput.addEventListener("input", function () {
        maxRange.value = this.value;
        updateSlider();
    });

    dragElement(minThumb, minRange);
    dragElement(maxThumb, maxRange);

    // Make slider move more slowly when hovered
    minRange.addEventListener("mouseenter", () => setStepSize(1));
    minRange.addEventListener("mouseleave", () => setStepSize(5));
    maxRange.addEventListener("mouseenter", () => setStepSize(1));
    maxRange.addEventListener("mouseleave", () => setStepSize(5));

    updateSlider();


</script>
