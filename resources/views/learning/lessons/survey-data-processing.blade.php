<?php
// Topic 13.6: Survey Data Processing
$topic_13_6 = <<<'HTML'
<p>Survey data processing converts raw field measurements into clean, structured GIS layers. It involves importing coordinates, removing errors, applying corrections, and building spatial features from survey codes.</p>

<h3>Learning goals</h3>
<ul>
    <li>Read a survey file</li>
    <li>Clean common errors</li>
    <li>Build features from codes</li>
</ul>

<h3>From file to map</h3>
<p>These simple steps show how the work is done, in order from start to finish.</p>

<div style="background:#1e293b; color:#fff; border-radius:8px; overflow:hidden; margin:15px 0;">
    <div style="background:#29384d; padding:10px 15px; font-size:13px;">steps.txt</div>
    <pre style="padding:16px; margin:0; white-space:pre-wrap; font-size:13px; line-height:1.9; color:#f1f5f9;"><code>1. Keep a copy of the raw file
2. Import the points with the correct CRS
3. Remove duplicates and wrong codes
4. Join points into lines and shapes
5. Check against known points</code></pre>
</div>

<h3>Processing steps</h3>
<p>The work moves from importing the raw file to checking the finished layer.</p>

<div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:15px; margin:20px 0;">
    <div style="border:1px solid #245b83; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#245b83; color:white; padding:12px; font-weight:bold; text-align:center;">Import</div>
        <div style="padding:15px; text-align:center;">
            <p>Add as delimited text with CRS.</p>
        </div>
    </div>
    <div style="border:1px solid #198754; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#198754; color:white; padding:12px; font-weight:bold; text-align:center;">Clean</div>
        <div style="padding:15px; text-align:center;">
            <p>Remove duplicates and errors.</p>
        </div>
    </div>
    <div style="border:1px solid #b45309; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#b45309; color:white; padding:12px; font-weight:bold; text-align:center;">Build</div>
        <div style="padding:15px; text-align:center;">
            <p>Join points using codes.</p>
        </div>
    </div>
    <div style="border:1px solid #7c3aed; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#7c3aed; color:white; padding:12px; font-weight:bold; text-align:center;">Check</div>
        <div style="padding:15px; text-align:center;">
            <p>Compare with known points.</p>
        </div>
    </div>
</div>

<h3>Quality checks</h3>
<p>Errors are much easier to fix before the data is used by others.</p>
<ul>
    <li>Look for duplicate IDs, missing heights and wrong codes.</li>
    <li>Use closure error and repeat measurements to judge quality.</li>
</ul>

<h3>Processing tools and calculations</h3>
<ul>
    <li><strong>Coordinate transformation</strong> – converting points from one datum or CRS to another. The correct transformation settings are needed to avoid shifts between layers.</li>
    <li><strong>Least squares adjustment</strong> – a statistical method for balancing measurement errors. It also estimates how reliable each adjusted point is after processing.</li>
    <li><strong>Data collectors</strong> – handheld devices that store points and codes in the field. They reduce typing mistakes because readings are transferred straight to the computer.</li>
</ul>

<div style="background:#fff3e0; border-left:4px solid #FF9800; padding:10px; margin:15px 0; border-radius:4px;">
    <p style="margin:0"><strong>Practical tip:</strong> Keep the raw file untouched and work on a copy.</p>
</div>
HTML;
echo $topic_13_6;
?>