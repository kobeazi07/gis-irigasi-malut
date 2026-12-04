@php
    $ideas = [
        ['title' => 'Create a Blog Post for your product', 'description' => 'Tell readers how to get the most from your product.', 'href' => '#dasher-products', 'action' => 'Read Now'],
        ['title' => 'Highlight your best sellers', 'description' => 'Give your most popular products a prominent place.', 'href' => '#dasher-products', 'action' => 'Read Now'],
        ['title' => 'Review your recent orders', 'description' => 'Check the latest shipments and processing status.', 'href' => '#dasher-orders', 'action' => 'Read Now'],
    ];
    $places = [
        ['label' => 'United States', 'value' => 24000, 'coordinates' => [53, 72]],
        ['label' => 'India', 'value' => 18000, 'coordinates' => [194, 90]],
        ['label' => 'United Kingdom', 'value' => 12000, 'coordinates' => [130, 59]],
        ['label' => 'Australia', 'value' => 8000, 'coordinates' => [248, 139]],
    ];
    $revenue = [
        ['label' => 'Total Income', 'value' => 120000, 'points' => ['Mon' => 59, 'Tue' => 107, 'Wed' => 80, 'Thu' => 130, 'Fri' => 99, 'Sat' => 140, 'Sun' => 125]],
        ['label' => 'Total expenses', 'value' => 198214, 'points' => ['Mon' => 96, 'Tue' => 135, 'Wed' => 102, 'Thu' => 153, 'Fri' => 119, 'Sat' => 166, 'Sun' => 145]],
    ];
    $productSales = [
        ['label' => 'Smartphones', 'value' => 22120, 'share' => 38.1],
        ['label' => 'Laptops', 'value' => 14800, 'share' => 25.5],
        ['label' => 'Accessories', 'value' => 13000, 'share' => 22.4],
        ['label' => 'Other', 'value' => 8100, 'share' => 14],
    ];
    $gender = [
        ['label' => 'Male', 'value' => 62],
        ['label' => 'Female', 'value' => 48],
        ['label' => 'Other', 'value' => 32],
    ];
    $orders = [
        ['#DU005', '$150', 'Standard', 'Jan 20, 2025', 'Shipped', 'info'],
        ['#DU004', '$200', 'Express', 'Jan 22, 2025', 'Pending', 'warning'],
        ['#DU003', '$300', 'Overnight', 'Jan 18, 2025', 'Cancel', 'danger'],
    ];
    $products = [
        ['Transparent Sunglasses', 'product-sunglasses', '454', '$50,000', '5/5', 'In Stock', 'info'],
        ['Frames Still Life Glasses', 'product-frames', '454', '$50,000', '5/5', 'In Stock', 'info'],
        ['Slightly Rounded Frame', 'product-third', '124', '$30,000', '4/5', 'Low Stock', 'warning'],
    ];
@endphp

<div class="dasher:grid dasher:gap-4">
    <div class="dasher:grid dasher:gap-4 dasher:lg:grid-cols-[1.6fr_1fr]">
        <x-dasher.welcome-banner title="Hello Ana," data-dasher-specimen="5556">
            Welcome to your E-commerce Dashboard! Monitor your sales, track your progress, and gain valuable insights.
            <x-slot:action>
                <x-dasher.button variant="solid" tone="dark">Start AI</x-dasher.button>
            </x-slot:action>
        </x-dasher.welcome-banner>
        <x-dasher.ideas-carousel title="Ideas for You" :slides="$ideas" data-dasher-specimen="5627" />
    </div>
    <div class="dasher:grid dasher:gap-4 dasher:md:grid-cols-3">
        <x-dasher.metric-card label="Orders" value="5,312" change="2.29%" variant="orders" data-dasher-specimen="5565" />
        <x-dasher.metric-card label="Revenue" value="$120,000" change="2.19%" variant="revenue" data-dasher-specimen="5586" />
        <x-dasher.metric-card label="Conversion Rate" value="3.5%" change="3.19%" direction="down" variant="conversion" data-dasher-specimen="5606" />
    </div>
    <div class="dasher:grid dasher:items-start dasher:gap-4 dasher:md:grid-cols-2">
        <x-dasher.chart-card title="Revenue by Location" variant="location" :series="$places" data-dasher-specimen="5650" />
        <x-dasher.chart-card title="Revenue" variant="revenue" :series="$revenue" data-dasher-specimen="5865" />
        <x-dasher.chart-card title="Product Sales" variant="product" :series="$productSales" data-dasher-specimen="5920" />
        <x-dasher.chart-card title="Sales by Gender" variant="gender" :series="$gender" data-dasher-specimen="5985" />
    </div>
    <x-dasher.table id="dasher-orders" caption="Orders" variant="orders" data-dasher-specimen="6017" class="dasher:scroll-mt-20">
        <x-slot:head>
            <tr class="dasher:whitespace-nowrap">
                @foreach (['Order ID', 'Amount', 'Shipping Method', 'Delivery Date', 'Status', 'Actions'] as $column)
                    <th scope="col">{{ $column }}</th>
                @endforeach
            </tr>
        </x-slot:head>
        @foreach ($orders as [$id, $amount, $shipping, $date, $status, $tone])
            <tr>
                <td>{{ $id }}</td><td>{{ $amount }}</td><td>{{ $shipping }}</td><td>{{ $date }}</td>
                <td><x-dasher.badge variant="subtle" :$tone>{{ $status }}</x-dasher.badge></td>
                <td><x-dasher.button variant="white" size="small" :aria-label="'View order '.$id">View</x-dasher.button></td>
            </tr>
        @endforeach
    </x-dasher.table>
    <x-dasher.table id="dasher-products" caption="Top Selling Products" variant="products" data-dasher-specimen="6084" class="dasher:scroll-mt-20">
        <x-slot:head>
            <tr class="dasher:whitespace-nowrap">
                @foreach (['Product', 'Sale', 'Revenue', 'Rating', 'Status'] as $column)
                    <th scope="col">{{ $column }}</th>
                @endforeach
            </tr>
        </x-slot:head>
        @foreach ($products as [$product, $photo, $sales, $price, $rating, $stock, $tone])
            <tr>
                <td>
                    <div class="dasher:flex dasher:items-center dasher:gap-2">
                        <img src="{{ asset('assets/dasher-kit/'.$photo.'.png') }}" width="40" height="40" alt="" class="dasher:size-10 dasher:rounded-control dasher:object-cover">
                        {{ $product }}
                    </div>
                </td>
                <td>{{ $sales }}</td><td>{{ $price }}</td>
                <td><span class="dasher:text-warning" aria-hidden="true">★</span> {{ $rating }}</td>
                <td><x-dasher.badge variant="subtle" :$tone>{{ $stock }}</x-dasher.badge></td>
            </tr>
        @endforeach
    </x-dasher.table>
</div>
