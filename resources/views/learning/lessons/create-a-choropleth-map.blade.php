<?php
// Topic 16.8: Create a Choropleth Map
$topic_16_8 = <<<'HTML'
<p>A choropleth colours areas by a value, such as population per ward.</p>

<h3>Learning goals</h3>
<ul>
    <li>Pick a numeric field</li>
    <li>Set up graduated colours</li>
    <li>Present the map clearly</li>
</ul>

<h3>Visual Guide: Population per ward in four classes</h3>
<div style="display: flex; justify-content: center; align-items: center; margin: 20px 0;">
    <div style="width: 100%; max-width: 600px; display: flex; flex-direction: column; align-items: center; background: #eef4f0; padding: 15px; border-radius: 6px;">
        <div style="font-weight: bold; color: #005a70; margin-bottom: 10px;">Population per ward in four classes</div>
        
        <svg viewBox="0 0 600 250" style="width: 100%;">
            <!-- Wards -->
            <polygon points="20,20 160,20 160,120 20,120" fill="#e3f2fd" stroke="#005a70" stroke-width="2" />
            <text x="90" y="60" font-size="18" fill="#005a70" font-weight="bold" text-anchor="middle">W3</text>
            <text x="90" y="85" font-size="14" fill="#005a70" text-anchor="middle">3,200</text>

            <polygon points="160,20 300,20 300,120 160,120" fill="#90caf9" stroke="#005a70" stroke-width="2" />
            <text x="230" y="60" font-size="18" fill="#005a70" font-weight="bold" text-anchor="middle">W4</text>
            <text x="230" y="85" font-size="14" fill="#005a70" text-anchor="middle">6,900</text>

            <polygon points="20,120 160,120 160,220 20,220" fill="#42a5f5" stroke="#005a70" stroke-width="2" />
            <text x="90" y="160" font-size="18" fill="#005a70" font-weight="bold" text-anchor="middle">W1</text>
            <text x="90" y="185" font-size="14" fill="#005a70" text-anchor="middle">5,400</text>

            <polygon points="160,120 300,120 300,220 160,220" fill="#1565c0" stroke="#005a70" stroke-width="2" />
            <text x="230" y="160" font-size="18" fill="#fff" font-weight="bold" text-anchor="middle">W2</text>
            <text x="230" y="185" font-size="14" fill="#fff" text-anchor="middle">8,100</text>

            <!-- Legend -->
            <rect x="330" y="160" width="250" height="30" fill="#fff" stroke="#005a70" stroke-width="1" />
            <rect x="330" y="160" width="60" height="30" fill="#e3f2fd" />
            <text x="360" y="180" font-size="12" fill="#333" text-anchor="middle"> &lt; 4k</text>
            <rect x="390" y="160" width="60" height="30" fill="#90caf9" />
            <text x="420" y="180" font-size="12" fill="#333" text-anchor="middle">4-6k</text>
            <rect x="450" y="160" width="65" height="30" fill="#42a5f5" />
            <text x="482" y="180" font-size="12" fill="#333" text-anchor="middle">6-8k</text>
            <rect x="515" y="160" width="65" height="30" fill="#1565c0" />
            <text x="547" y="180" font-size="12" fill="#fff" text-anchor="middle">8k +</text>
            
            <text x="330" y="150" font-size="11" fill="#666">people</text>
            <text x="455" y="210" font-size="11" fill="#666" text-anchor="middle">light to dark = low to high</text>
        </svg>
    </div>
</div>

<h3>Colouring wards by population</h3>
<ol>
    <li>Make sure the polygon layer has a numeric field (population or density).</li>
    <li>Open Layer Styling (F7) and choose Graduated.</li>
    <li>Pick the value field and a colour ramp from light to dark.</li>
    <li>Choose a mode (Natural Breaks or Quantile) and 4 to 6 classes, then click Classify.</li>
    <li>Prefer a density (people per hectare) over a raw count when ward sizes differ.</li>
    <li>Add the map to a Print Layout with a title and legend and export it.</li>
</ol>

<h3>Choropleth settings</h3>
<p>Each setting changes how readers see the pattern.</p>
<ul>
    <li><strong>Value field:</strong> A numeric column such as population.</li>
    <li><strong>Colour ramp:</strong> Light to dark, from low to high.</li>
    <li><strong>Classes:</strong> Usually 4 to 6 groups.</li>
    <li><strong>Mode:</strong> Natural Breaks or Quantile.</li>
</ul>

<h3>Making the map honest and readable</h3>
<p>Good choices keep the map clear and fair to the data.</p>
<ul>
    <li>Raw counts favour large wards, so use a density when ward sizes differ.</li>
    <li>Show a legend and say whether the values are counts or densities.</li>
</ul>

<h3>Class methods and presentation</h3>
<ul>
    <li><strong>Natural Breaks:</strong> It groups similar values together and finds natural gaps. It suits data with clear clusters.</li>
    <li><strong>Quantile:</strong> It puts the same number of features in every class. It is easy to read but can hide big differences.</li>
    <li><strong>Print layout:</strong> Add a title, legend, scale bar and north arrow before exporting. A map without a legend cannot be read.</li>
</ul>

<div class="tip" style="background:#fff3e0; border-left:4px solid #FF9800; padding:10px; margin:15px 0; border-radius:4px;">
    <p style="margin:0"><strong>Practical tip:</strong> Use one colour hue for one variable and keep the number of classes small.</p>
</div>
HTML;
echo $topic_16_8;
?>