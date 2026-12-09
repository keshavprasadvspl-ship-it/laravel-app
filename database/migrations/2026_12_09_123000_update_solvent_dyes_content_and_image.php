<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $html = <<<'HTML'
<div class="row">
<div class="col-md-5"></div>
<div class="col-md-7"><p>SD International is one of the leading suppliers, and exporter of Solvent Dyes. SD International offers Solvent Dyes well known for using superior purity chemicals from trusted vendors to meet International Industry standards. SD International is one of the leading Solvent Dyes exporters and suppliers of high grade and superior quality chemical products in India to an industry-wide customer base.</p></div>
</div>
<h2>Solvent Dyes Supplier</h2>
<p>Solvent dyes are oil- and organic-solvent-soluble colorants that dissolve directly into non-polar media rather than dispersing as insoluble pigment particles. Valued for high transparency, vivid vibrancy, and heat stability, they are widely used in plastics, coatings, inks, fuel marking, and specialty industrial applications.</p>
<h3>Key Properties of Solvent Dyes</h3>
<ul>
<li><strong>Complete Solubility in Organic Media:</strong> Dissolves cleanly at the molecular level in non-polar organic solvents, hydrocarbons, esters, ketones, alcohols, and molten polymers—without leaving suspended particles or sediment.</li>
<li><strong>High Color Strength &amp; Transparency:</strong> Delivers vivid, clean shades with superior clarity and brilliance, making them ideal for transparent and translucent formulations.</li>
<li><strong>Excellent Thermal Stability:</strong> Withstands high processing and extrusion temperatures in engineering plastics and resins without shade drift or degradation.</li>
<li><strong>Superior Light &amp; Weather Fastness:</strong> Offers strong resistance to UV exposure and fading (especially across anthraquinone and metal-complex grades) for long-lasting color performance.</li>
<li><strong>Non-Migrating &amp; Non-Bleeding Performance:</strong> Forms a uniform molecular solution within compatible resins and coatings, minimizing migration, blooming, or bleed in finished products.</li>
<li><strong>Low Water Solubility &amp; Chemical Resistance:</strong> Remains stable in moisture-prone or chemically demanding industrial environments while maintaining consistent batch-to-batch purity.</li>
</ul>
<h4>Key Industrial Applications</h4>
<ul>
<li><strong>Plastics &amp; Polymer Coloring:</strong> Used in injection molding, extrusion, and compounding of PS, ABS, PMMA, PC, PET, PVC, and nylon to achieve brilliant transparent or opaque finishes.</li>
<li><strong>Printing &amp; Packaging Inks:</strong> Formulated into flexographic, gravure, inkjet, ballpoint pen, and permanent marker inks requiring smooth flow, fast drying, and sharp color density.</li>
<li><strong>Wood Stains, Varnishes &amp; Industrial Coatings:</strong> Provides deep, grain-enhancing transparency and uniform penetration in wood finishes, lacquers, automotive coatings, and metallic foils.</li>
<li><strong>Petroleum, Fuels &amp; Lubricants:</strong> Widely applied for fuel marking, tax/grade identification, and visual differentiation in gasoline, diesel, kerosene, greases, and hydraulic oils.</li>
<li><strong>Waxes, Candles &amp; Polishes:</strong> Blends evenly into paraffin, microcrystalline waxes, shoe polishes, and specialty wax formulations without clogging wicks.</li>
<li><strong>Resins, Adhesives &amp; Specialty Chemicals:</strong> Colors epoxy resins, acrylics, smoke compositions, and industrial cleaning or agricultural formulations where oil-phase compatibility is required.</li>
</ul>
HTML;

        DB::table('categories')
            ->where('slug', 'solvent-dyes')
            ->update([
                'image_url' => '/uploads/2026/12/solvent-dyes-featured.jpg',
                'description' => $html,
                'updated_at' => now(),
            ]);
    }

    public function down(): void
    {
        // Clean-up / revert handled by prior migration if needed
    }
};
