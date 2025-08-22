<?php
<section id="about" class="py-16 bg-gradient-to-b from-white via-green-50 to-amber-50">
  <div class="container mx-auto px-4">
    <!-- Why Choose Poorna Oils -->
    <div class="text-center mb-12">
      <div class="flex items-center justify-center space-x-2 mb-4">
        <!-- Replace Leaf icon with SVG or image -->
        <img src="path/to/leaf.svg" class="h-6 w-6 text-green-600" alt="Leaf Icon" />
        <span class="text-green-600 font-medium">Why Choose Us</span>
      </div>
      <h2 class="text-4xl text-green-800 mb-4">Why Choose Poorna Oils?</h2>
      <p class="text-green-600 text-lg max-w-3xl mx-auto">
        We are committed to bringing you the finest quality oils that combine traditional wisdom 
        with modern safety standards for your family's health and well-being.
      </p>
    </div>

    <!-- Benefits Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-16">
      <?php
      $benefits = [
        [
          "icon" => "shield.svg",
          "title" => "100% Purity Guaranteed",
          "description" => "Every drop is tested for purity. No adulterants, no artificial preservatives - just pure, natural oil."
        ],
        // ... add other benefits here ...
      ];
      foreach ($benefits as $benefit) {
        echo '<div class="border-0 shadow-lg hover:shadow-xl transition-all duration-300 group hover:scale-105 bg-white/80 backdrop-blur-sm">';
        echo '<div class="p-6 text-center space-y-4">';
        echo '<div class="w-16 h-16 bg-gradient-to-br from-green-100 to-green-200 rounded-full flex items-center justify-center mx-auto">';
        echo '<img src="path/to/' . $benefit["icon"] . '" class="h-8 w-8 text-green-600" alt="Icon" />';
        echo '</div>';
        echo '<h3 class="text-xl text-green-800 font-semibold">' . $benefit["title"] . '</h3>';
        echo '<p class="text-green-600 leading-relaxed">' . $benefit["description"] . '</p>';
        echo '</div></div>';
      }
      ?>
    </div>
    <!-- Continue converting the rest of the JSX to HTML/PHP -->
  </div>
</section>