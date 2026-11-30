<p>
    The Raster Calculator applies maths and logic to cells (map algebra) and writes a new raster.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Write layers as name@band</li>
    <li>Use comparison and logic operators</li>
    <li>Build a suitability mask</li>
    <li>Understand how NoData behaves</li>
</ul>

<h3>Example expression</h3>
<div style="background:#1e293b; color:#fff; border-radius:8px; overflow:hidden; margin:15px 0;">
    <div style="background:#29384d; padding:10px 15px; font-size:13px;">Raster &gt; Raster Calculator</div>
    <pre style="padding:16px; margin:0; white-space:pre-wrap; font-size:13px; line-height:1.9; color:#f1f5f9;"><code>"dem@1" > 100 AND "slope@1" &lt; 15
-- 1 = suitable cell (true), 0 = not suitable (false)</code></pre>
</div>

<h3>Building blocks</h3>
<div style="border-radius:8px; overflow:hidden; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Item</th>
            <th style="padding:10px; text-align:left;">Meaning</th>
        </tr>
        <tr><td style="padding:10px;">name@band</td><td style="padding:10px;">How layers are written, e.g. "dem@1"</td></tr>
        <tr><td style="padding:10px;">Operators</td><td style="padding:10px;">+ - * /, comparisons (&gt; &lt; =) and logic (AND, OR)</td></tr>
        <tr><td style="padding:10px;">Comparison result</td><td style="padding:10px;">1 (true) or 0 (false): ideal for suitability masks</td></tr>
        <tr><td style="padding:10px;">NoData</td><td style="padding:10px;">NoData in any input gives NoData in the output</td></tr>
        <tr><td style="padding:10px;">Tool</td><td style="padding:10px;">Raster &gt; Raster Calculator</td></tr>
    </table>
</div>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Build the expression in small steps and check each result before combining.</p>
</div>