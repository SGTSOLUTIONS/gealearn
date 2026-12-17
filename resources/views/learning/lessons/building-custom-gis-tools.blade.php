{{-- resources/views/learning/lessons/8-27-custom-tools.blade.php --}}
{{-- CONTENT ONLY --}}

<p>
    A custom GIS tool allows users to perform specific geographic
    operations without writing Python code each time. It combines
    Python scripts with user inputs to create reusable tools for
    common GIS tasks.
</p>

<h2>Learning Goals</h2>
<ul>
    <li>Understand the purpose of custom GIS tools</li>
    <li>Identify different types of custom GIS tools</li>
    <li>Create reusable geoprocessing functions using Python</li>
    <li>Understand how tools accept inputs and generate outputs</li>
    <li>Explore practical applications of custom GIS tools</li>
</ul>

<h2>Custom GIS Tools</h2>

<p>
    A custom GIS tool is a program designed to perform a particular
    geographic task. It accepts input data and parameters, executes
    a GIS operation, and produces an output dataset.
</p>

<p>
    For example, a buffer tool can allow users to select a road
    dataset, enter a buffer distance, and generate a new layer
    containing buffer zones.
</p>

<div class="custom-tool-info">
    <strong>Example:</strong>
    A road buffer tool can create a 50-metre zone around roads
    to identify nearby buildings or other geographic features.
</div>

<h2>How a Custom GIS Tool Works</h2>

<p>
    A custom GIS tool follows a sequence of steps, starting with
    user input and ending with the generated geographic output.
</p>

<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">User Inputs</div>
        <div class="gx-body">Select GIS data and enter processing parameters.</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">Tool Interface</div>
        <div class="gx-body">Collect and validate the selected inputs.</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">GIS Processing</div>
        <div class="gx-body">Execute the Python geoprocessing operation.</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">Output</div>
        <div class="gx-body">Save the processed geographic dataset.</div>
    </div>
</div>

<div class="custom-tool-footer">
    Custom GIS Tool: Input &rarr; Interface &rarr; Processing &rarr; Output
</div>

<h2>Common Types of Custom GIS Tools</h2>

<p>
    Custom GIS tools can be developed in different formats depending
    on the GIS software and how users need to access them.
</p>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1 QGIS Processing Script</div>
        <div class="gx-body">Adds a custom Python algorithm to the QGIS Processing Toolbox for performing GIS operations.</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2 QGIS Plugin</div>
        <div class="gx-body">Provides reusable GIS functionality through a graphical interface inside QGIS.</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3 ArcGIS Python Toolbox</div>
        <div class="gx-body">Uses a .pyt file to define custom geoprocessing tools in ArcGIS Pro.</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">4 Command-Line Tool</div>
        <div class="gx-body">Accepts parameters through a terminal and runs Python GIS operations.</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c5">
        <div class="gx-head">5 Web-Based GIS Tool</div>
        <div class="gx-body">Allows users to submit geographic data and run GIS operations through a web interface.</div>
    </div>
</div>

<h2>Creating a Reusable GIS Tool with Python</h2>

<p>
    Python functions make it possible to reuse the same GIS
    operation with different input files and parameters.
    The following example creates a buffer around geographic features.
</p>

<div style="background:#1e2b3c; border-radius:6px; overflow:hidden; margin:15px 0;">
    <div style="background:#293b52; color:#dce6f1; padding:10px 15px; font-size:13px;">
        Python &ndash; Reusable Buffer Function
    </div>
    <pre style="background:#1e2b3c; color:#f1f5f9; padding:18px; margin:0; font-family:Consolas, monospace; font-size:14px; line-height:1.5; overflow-x:auto;"><code>import geopandas as gpd


def create_buffer(input_file, distance, output_file):

    # Read the input GIS dataset
    gdf = gpd.read_file(input_file)

    # Create a buffer around each feature
    gdf["geometry"] = gdf.geometry.buffer(distance)

    # Save the output dataset
    gdf.to_file(output_file, driver="GPKG")

    print("Buffer created successfully!")

    return output_file</code></pre>
</div>

<p>
    The <code>create_buffer()</code> function accepts three parameters:
    the input file, buffer distance, and output file. It reads the
    dataset, creates buffer geometries, and saves the result.
</p>

<h3>Using the Function</h3>

<p>
    The function can be called with different input datasets,
    buffer distances, and output filenames.
</p>

<div style="background:#1e2b3c; border-radius:6px; overflow:hidden; margin:15px 0;">
    <div style="background:#293b52; color:#dce6f1; padding:10px 15px; font-size:13px;">
        Python &ndash; Function Call
    </div>
    <pre style="background:#1e2b3c; color:#f1f5f9; padding:18px; margin:0; font-family:Consolas, monospace; font-size:14px; line-height:1.5; overflow-x:auto;"><code>import geopandas as gpd

create_buffer(
    "roads.gpkg",
    50,
    "roads_buffer.gpkg"
)</code></pre>
</div>

<div class="custom-tool-info">
    <strong>Important:</strong>
    Buffer distance uses the coordinate units of the dataset.
    Use a suitable projected coordinate reference system with
    metre units when the required distance is in metres.
</div>

<h2>Running a Custom Tool from the Command Line</h2>

<p>
    A Python GIS function can also be connected to command-line
    arguments. This allows users to provide input filenames,
    processing values, and output locations through a terminal.
</p>

{{-- Fixed: dark terminal/blackboard style matching the Python code blocks --}}
<div style="background:#1e2b3c; border-radius:6px; overflow:hidden; margin:15px 0;">
    <div style="background:#293b52; color:#dce6f1; padding:10px 15px; font-size:13px;">
        Python &ndash; Complete Command-Line Tool
    </div>
    <pre style="background:#1e2b3c; color:#f1f5f9; padding:18px; margin:0; font-family:Consolas, monospace; font-size:14px; line-height:1.5; overflow-x:auto;"><code>import geopandas as gpd
import argparse

def create_buffer(input_file, distance, output_file):

    gdf = gpd.read_file(input_file)

    gdf["geometry"] = gdf.geometry.buffer(distance)

    gdf.to_file(output_file, driver="GPKG")

    print("Buffer created successfully!")


parser = argparse.ArgumentParser(
    description="Create a GIS buffer"
)

parser.add_argument("input_file")
parser.add_argument("distance", type=float)
parser.add_argument("output_file")

args = parser.parse_args()

create_buffer(
    args.input_file,
    args.distance,
    args.output_file
)</code></pre>
</div>

<p>Example command:</p>

{{-- Fixed: Terminal block with dark blackboard style --}}
<div style="background:#1e2b3c; border-radius:6px; overflow:hidden; margin:15px 0;">
    <div style="background:#293b52; color:#dce6f1; padding:10px 15px; font-size:13px;">
        Terminal &ndash; Command Prompt
    </div>
    <pre style="background:#1e2b3c; color:#f1f5f9; padding:18px; margin:0; font-family:Consolas, monospace; font-size:14px; line-height:1.5; overflow-x:auto;"><code>python buffer_tool.py roads.gpkg 50 roads_buffer.gpkg</code></pre>
</div>

<p>
    In this command, the user provides the input dataset,
    buffer distance, and output filename. The script uses
    these values to execute the buffer operation.
</p>

<h2>Applications of Custom GIS Tools</h2>

<p>
    Custom tools help automate frequently performed GIS tasks
    and make complex operations easier to repeat.
</p>
<ul>
    <li><strong>Road Network Analysis:</strong> Create road buffers and analyse nearby geographic features.</li>
    <li><strong>Urban Planning:</strong> Identify suitable areas for development using spatial analysis.</li>
    <li><strong>Environmental Analysis:</strong> Process land-use and vegetation datasets.</li>
    <li><strong>Water Resource Management:</strong> Analyse rivers, drainage networks, and watersheds.</li>
    <li><strong>Data preparation:</strong> Reproject, process, and export multiple spatial layers.</li>
</ul>

<div class="custom-tool-tip">
    <p style="margin:0">
        <strong>Important:</strong>
        Design custom GIS tools with clear input parameters,
        meaningful output filenames, and useful error messages.
        Test the tool with different datasets before sharing it
        with other users.
    </p>
</div>