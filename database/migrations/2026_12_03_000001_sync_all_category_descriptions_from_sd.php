<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $updates = [
            'f-d-c-colours' => <<<'HTML_F_D_C_COLOURS'
<div class="row">
<div class="col-md-5"></div>
<div class="col-md-7"><p>SD International is one of the leading suppliers, and exporter of F D & C Colours. SD International offers F D & C Colours well known for using superior purity chemicals from trusted vendors to meet International Industry standards. S D International is one of the leading F D & C Colours exporters and suppliers of high grade and superior quality chemical products in India to an industry-wide customer base.</p>
</div>
</div>
<h2>F D & C Colours Supplier</h2>
<p>F D & C Colours Dyes are certified water-soluble synthetic food colorants. These can be manufactured as in powders, granules, and liquids form. The Anionic dyes have a sulphonic or carboxylic group. Cationic dyes have amino or aminomethyl as the basic group which is available as acid salts. Azo dyes have 1-3 azo bonds which makes the largest permitted food dye.<br/>
These dyes absorb light and reflect a certain wavelength that is perceived as its color. Dyes need to be certified for their safety which is used as a food colorant or cosmetic colorant. A dye that is listed as “FD&C” is permitted by the Food & Drug Administration that can be added to foods, drugs, and cosmetics. “D&C” means the dye can be used only in drugs and cosmetics.<br/>
Food Colourants can be dye, pigment, or substance that imparts colour when it is added to food or drink. It comes in many forms which consist of liquids, powders, gels, and pastes. It can be used in both commercial food production and domestic cooking.  They can also be used in a variety of non-food applications which include cosmetics, pharmaceuticals, home craft projects, and medical devices.<br/>
Food dyes products are valuable to us as they make the appearance of food and drinks more pleasant to taste. Drug dyes make the medicines more pleasing to the eye and can be easier to identify. Cosmetic dyes enhance beauty & allow more creativity.</p>
<h3>Applications of F D & C Colours Dyes</h3>
<p>F D & C Colours Dyes are used in a range of non-food applications including pharmaceuticals, home craft projects, cosmetics, and medical devices. They are also used both in domestic cooking and commercial food production.</p>
HTML_F_D_C_COLOURS,
            'basic-dyes' => <<<'HTML_BASIC_DYES'
<div class="row">
<div class="col-md-5"></div>
<div class="col-md-7"><p>SD International is one of the leading supplier, and exporters of Basic Dyes. SD International offers Basic Dyes well known for using superior purity chemicals from trusted vendors to meet International Industry standards. S D International is one of the leading Basic Dyes exporters and suppliers of high grade and superior quality chemical products in India to an industry-wide customer base.</p>
</div>
</div>
<h2>Basic Dyes Supplier</h2>
<p>Basic dyes are one of the types of dyes manufactured by generating aromatic bases by reacting with acids which can be organic and inorganic acids. They are salts of organic bases and are also called cationic dyes as when the solution in which they are used ionizes its ions becomes positively charged ions known as cations.</p>
<h3>Applications of Basic Dyes</h3>
<p>Basic Dyes are used for dyeing mod-acrylic fibers, wool, silk, and acrylic fibers.</p>
HTML_BASIC_DYES,
            'vat-dyes' => <<<'HTML_VAT_DYES'
<div class="row">
<div class="col-md-5"></div>
<div class="col-md-7">SD International is one of the leading suppliers, and exporter of Vat dyes. SD International offers Vat dyes well known for using superior purity chemicals from trusted vendors to meet International Industry standards. S D International is one of the leading Vat dyes exporters and suppliers of high grade and superior quality chemical products in India to an industry-wide customer base.</div>
</div>
<h2>Vat Dyes Supplier</h2>
<p><span style="font-weight: 400">Vat dyes are extensively and most significant dyes for cotton and cellulosic fibers dyeing and printing as they exhibit excellent fastness including perspiration, light, washing, chlorine, and rubbing fastness. Vat dyes are chemically complex dyes, insoluble in water, and need to be reduced to leuco form in sodium hydrosulphite alkaline solution before applying it to cotton/rayon fibers.</span></p>
<p><b>Properties of Vat dyes:</b></p>
<ul>
<li style="font-weight: 400"><span style="font-weight: 400">Vat dyes are generally insoluble in water and natural colouring dyes.</span></li>
<li style="font-weight: 400"><span style="font-weight: 400">The vatting process is necessary for making the insoluble vat dyes into a soluble form. The final colour is achieved by the oxidation process.</span></li>
<li style="font-weight: 400"><span style="font-weight: 400">The dye is applied in a soluble and reduced form to permeate the fiber and then oxidized in the fiber back to its original insoluble form.</span></li>
<li style="font-weight: 400"><span style="font-weight: 400">Any of a large class of water-insoluble dyes, such as indigo and the anthraquinone derivatives, are used particularly on cellulosic fibers.</span></li>
<li style="font-weight: 400"><span style="font-weight: 400">Brilliant colours are attained in most shades as vat dyes are having especially washing fastness and lightfastness.</span></li>
</ul>
<h3>Applications of Vat Dyes</h3>
<p><span style="font-weight: 400">Vat dyes are extensively used for colouring cellulosic fiber especially cotton fiber. Vat dyes are widely used for running the dyeing process of cotton yarns used for producing jeans or denim products.</span></p>
HTML_VAT_DYES,
            'powder-solvent-dyes' => <<<'HTML_POWDER_SOLVENT_DYES'
<div class="row">
<div class="col-md-5"></div>
<div class="col-md-7">SD International is one of the leading suppliers, and exporter of Solvent dyes. SD International offers Solvent dyes well known for using superior purity chemicals from trusted vendors to meet International Industry standards. S D International is one of the leading Solvent dyes exporters and suppliers of high grade and superior quality chemical products in India to an industry-wide customer base.</div>
</div>
<h2>Powder Solvent Dyes Supplier</h2>
<p>Powder Solvent dyes are soluble in organic solvents and are regularly used as a solution for organic solvents. Solvent dyes particularly come in red, blue, yellow, and green colours. Red and yellow solvent dyes are generally azo dyes, whereas the green and blue solvent dyes generally belong to anthraquinone dyes.</p>
<h3>Properties of Powder Solvent Dyes</h3>
<p>Powder Solvent Dyes are little polar or bipolar in nature and insoluble in water.<br/>
They form a colloidal solution and do not undergo ionization.<br/>
Powder Solvent Dyes are soluble in nonpolar solutions including in aromatic hydrocarbons, fats, alcohols, waxes, oils, etc.</p>
<p>Powder Solvent dyes enhance colour with good consistency and have almost better lightfastness than other dyes and quality with their solid capacity of dissolving in organic solvents due to granular redisposition.</p>
<h4>Applications of Powder Solvent Dyes</h4>
<p>Powder Solvent dyes are extensively used for printing for marking inks, inkjet inks, gold imitation of metalized polyester films, and glass coloration.<br/>
Used in the pyrotechnics industry for signalling smoke, and in the media industry for magazines and newspapers.<br/>
Powder Solvent dyes are used to produce stains that identify with numerous cell structure components.</p>
<p>PowderSolvent dyes are extensively used in the Plastic Industry, Medical Research / Diagnostics used for nylon, polyester, PMMA, PETP, colour acetates, acrylics, PVC, polystyrene, and styrene monomers.<br/>
Solvent dyes are extensively used for Fibers, Filaments, Wood Stains, Metalized Polyester Films, Food Industry, Hydrocarbon Fuels, and Waxes.</p>
HTML_POWDER_SOLVENT_DYES,
            'metal-complex-solvent-dyes' => <<<'HTML_METAL_COMPLEX_SOLVENT_DYES'
<div class="row">
<div class="col-md-5"></div>
<div class="col-md-7">SD International is one of the leading suppliers, and exporter of Metal Complex Solvent Dyes. SD International offers Metal Complex Solvent Dyes well known for using superior purity chemicals from trusted vendors to meet International Industry standards. S D International is one of the leading Metal Complex Solvent Dyes exporters and suppliers of high grade and superior quality chemical products in Niger to an industry-wide customer base.</div>
</div>
<h2>Metal Complex Solvent Dyes Supplier</h2>
<p>Metal complex solvent dyes are mainly anionic chromium and cobalt complexes of azo dyes. These dyes are generally soluble in glycol ethers, alcohols, esters and ketones and are used in high performance solvent based coatings & ink.</p>
<p><strong>Properties of Metal Complex Solvent dyes:</strong><br/>
Metal complex solvent dyes have radiant shade and excellent solubility and miscibility in a wide range of organic solvents. Dyes have transparent & light fast shades and hence universal coating and printing ink applications.</p>
<p>Metal complex dyes have good compatibility with various sorts of natural and synthetic resins and properties of solubility in light, heat, solvents, fastness and strong colour strength are far better than current solvent dyes.</p>
<h3>Applications of Metal Complex Solvent Dyes</h3>
<p>Metal Complex Solvent Dyes are used in Aluminium foil colouring, Baking finishes, wood stains, hot stamping foil colouring, Plastic coating, Leather finishes, Stationery ink and Printing inks. They are also used as a water-based ink, high-grade coatings, suitable for all kinds of plastic colourings.</p>
HTML_METAL_COMPLEX_SOLVENT_DYES,
            'disperse-dyes' => <<<'HTML_DISPERSE_DYES'
<div class="row">
<div class="col-md-5"></div>
<div class="col-md-7">
SD International is one of the leading suppliers, and exporter of Disperse dyes. SD International offers Disperse dyes well known for using superior purity chemicals from trusted vendors to meet International Industry standards. S D International is one of the leading Disperse dyes exporters and suppliers of high grade and superior quality chemical products in India to an industry-wide customer base.</div>
</div>
<h2>Disperse Dyes Supplier</h2>
<p>Disperse dyes are a class of non-ionic dyes, having low water solubility. Disperse dyes are generally available in powder form, prepared by milling the press cake with an approximate weight of an appropriate auxiliary chemicals and water, then drying, and mixing with suitable diluents which gives the dye product having 15–40% dye. As these particles have very fine particle size (≤1 μm) which provides a very large surface area aiding in dissolution which allows uptake by the fibre. The dyeing rate varies considerably according to the choice of dispersing agent used during the grinding process.</p>
<h3>Properties of Disperse Dyes</h3>
<p>Disperse dyes are derivatives of azo, quinine anthraquinone, nitro groups. The chemical structure of most dyes are single azo class or mono azo class type, accounting for around 80% of all the dispersed dyes. Anthraquinone are about 15%, all other structures are about 5%. Disperse dyes are organic substances which are free of ionizing groups.</p>
<p>Disperse dyes are non-soluble in water and in nature and a dispersing agent is needed for the dyeing process. As fastness properties especially light fastness and wet fastness are good to excellent they are widely used for dyeing synthetic fibers. Their dyeing process is carried out in high temperature and molecular size is smaller than other dyes.</p>
<h4>Applications of Disperse Dyes</h4>
<p>Disperse dyes are mainly used for dyeing fabric of polyester yarn. Due to their chemical properties detailed above, disperse dyes are usually used for colouring synthetic fibers such as nylon, acrylic, polyester, and acetate rayon.</p>
<p>Most types of polyester fabric lack ionic properties and are hydrophobic, which makes them very difficult to colour with other than disperse dyes. Disperse dyes are also used to dye resins and plastics for surface and general colouring uses.</p>
HTML_DISPERSE_DYES,
            'direct-dyes' => <<<'HTML_DIRECT_DYES'
<div class="row">
<div class="col-md-5"></div>
<div class="col-md-7">SD International is one of the leading suppliers, and exporters of Direct Dyes. SD International offers Direct Dyes well known for using superior purity chemicals from trusted vendors to meet International Industry standards. S D International is one of the leading Direct Dyes exporters and suppliers of high grade and superior quality chemical products in India to an industry-wide customer base.</div>
</div>
<h2>Direct Dyes Supplier</h2>
<p>Direct Dyes are typically anionic water soluble colorants and available in powder and liquid form and are suitable for high-temperature dyeing of cellulosic /polyester blends.</p>
<p><strong>Properties of Direct dyes:</strong><br/>
Direct dyes are highly tinctorial, have good light fastness, excellent levelling properties, and are economical.</p>
<h3>Applications of Direct Dyes</h3>
<ul>
<li style="font-weight: 400"><span style="font-weight: 400">Direct dyes are mainly used in cotton and viscose printing and dyeing, silk and wool dyeing.</span></li>
<li style="font-weight: 400"><span style="font-weight: 400">Direct dyes are used for paper and leather dyeing.</span></li>
<li style="font-weight: 400"><span style="font-weight: 400">Direct dyes are used for paper colour and grass products dyeing, and discharge printing inks.</span></li>
</ul>
HTML_DIRECT_DYES,
            'acid-dyes' => <<<'HTML_ACID_DYES'
<div class="row">
<div class="col-md-5"></div>
<div class="col-md-7">SD International is one of the leading supplier, and exporters of Acid Dyes. SD International offers Acid Dyes well known for using superior purity chemicals from trusted vendors to meet International Industry standards. S D International is one of the leading Acid Dyes exporters and suppliers of high grade and superior quality chemical products in India to an industry-wide customer base.</div>
</div>
<h2>Acid Dyes Supplier</h2>
<p><span style="font-weight: 400">Acid dyes are a water soluble class of dyes with anionic properties. These textile acid dyes are very effective for protein fibers such as wool, nylon, silk, and modified acrylics. Acid dyes are fixed to the fibers by hydrogen bonding, Vander Waals forces and ionic linkages.</p>
<p><b>Properties of Acid dyes:</b></p>
<ul>
<li style="font-weight: 400"><span style="font-weight: 400">Since Acid dyes are sold as a sodium salt, therefore these form a large anion in the aqueous medium.</span></li>
<li style="font-weight: 400"><span style="font-weight: 400">Acid dyes are anionic in nature.</span></li>
<li style="font-weight: 400"><span style="font-weight: 400">Acid dyes are suitable for wool, silk, polyamide and modified acrylics.</span></li>
<li style="font-weight: 400"><span style="font-weight: 400">Acid dyes are applied from a strongly acidic to neutral pH bath.</span></li>
<li style="font-weight: 400"><span style="font-weight: 400">Acid dyes have no affinity for cotton cellulose, hence not suitable for cellulose.</span></li>
<li style="font-weight: 400"><span style="font-weight: 400">Acid dyes combine with the fiber by hydrogen bonds, Vander Waals forces or through ionic linkages.</span></li>
</ul>
<h3>Applications of Acid Dyes</h3>
<p><span style="font-weight: 400">Acid dyes are mainly used to dye natural protein (wool and silk), synthetic polyamide (nylon), acrylics and blends of these fibres. Some acid dyes are used as food colorants, and some can also be used to stain organelles in the medical field.</span></p>
HTML_ACID_DYES,
            'cationic-dyes' => <<<'HTML_CATIONIC_DYES'
<div class="row">
<div class="col-md-5"></div>
<div class="col-md-7">SD International is one of the leading supplier, and exporters of Cationic Dyes. SD International offers Cationic Dyes well known for using superior purity chemicals from trusted vendors to meet International Industry standards. S D International is one of the leading Cationic Dyes exporters and suppliers of high grade and superior quality chemical products in India to an industry-wide customer base.</div>
</div>
<h2>Cationic Dyes Supplier</h2>
<p><span style="font-weight: 400">Cationic dyes are one of the types of dyes manufactured by generating aromatic bases by reacting with acids which can be organic and inorganic acids. They are salts of organic bases and are also called cationic dyes as when the solution in which they are used ionizes, its ions become positively charged ions known as cations.</span></p>
<p><b>Properties of Cationic dyes:</b></p>
<ul>
<li style="font-weight: 400"><span style="font-weight: 400">Sparingly soluble in water.</span></li>
<li style="font-weight: 400"><span style="font-weight: 400">Highly soluble in alcohol and spirits.</span></li>
<li style="font-weight: 400"><span style="font-weight: 400">Superb colour intensity and brilliance characteristics than other dyes.</span></li>
</ul>
<h3>Applications of Cationic Dyes</h3>
<p><span style="font-weight: 400">Cationic dyes are specially developed for Acrylic Fibre dyeing extensively used in the manufacturing of Fur Toys, Dress Materials, Knitting Goods, Decorative Fabrics, Blankets, Carpets, Sarees, etc.</span></p>
HTML_CATIONIC_DYES,
            'reactive-dyes' => <<<'HTML_REACTIVE_DYES'
<div class="row">
<div class="col-md-5"></div>
<div class="col-md-7">SD International is one of the leading suppliers, and exporters of Reactive Dyes. SD International offers Reactive Dyes well known for using superior purity chemicals from trusted vendors to meet International Industry standards. S D International is one of the leading Reactive Dyes exporters and suppliers of high grade and superior quality chemical products in India to an industry-wide customer base.</div>
</div>
<h2>Reactive Dyes Supplier</h2>
<p><span style="font-weight: 400">Reactive Dyes chemically react with cellulose to form a covalent bond between the dye molecule and cellulose and with fiber polymer, becomes parts of the fiber. Reactive Dyes are organic dyes and are generally used for importing colour on cellulosic fibers.</span></p>
<p><b>Properties of Reactive dyes:</b></p>
<ul>
<li style="font-weight: 400"><span style="font-weight: 400">Reactive dyes are anionic dyes that are soluble in water, found in liquid, powder, and print paste form.</span></li>
<li style="font-weight: 400"><span style="font-weight: 400">Reactive dyes have good perspiration fastness, very good light fastness, and good wash fastness resulting in brighter shades.</span></li>
<li style="font-weight: 400"><span style="font-weight: 400">Reactive dyes are economical, require low temperature, and less time for dyeing.</span></li>
</ul>
<h3>Applications of Reactive Dyes</h3>
<ul>
<li style="font-weight: 400"><span style="font-weight: 400">Reactive dyes are mainly used for cellulose fiber printing, polyamide fiber fabrics dyeing, and printing.</span></li>
<li style="font-weight: 400"><span style="font-weight: 400">Reactive dyes are used for discharge printing, wool, polyester/stick blended fabric dyeing, and printing.</span></li>
<li style="font-weight: 400"><span style="font-weight: 400">Reactive dyes are used in a knot, viscose, and their blended fabric dyeing and printing.</span></li>
</ul>
HTML_REACTIVE_DYES,
            'pigments' => <<<'HTML_PIGMENTS'
<div class="row">
<div class="col-md-5"></div>
<div class="col-md-7"><p>Buy high-quality Pigments from S D International – Leading manufacturer and exporter of is known for its high quality. S D International offers Pigments well known for using superior purity chemicals to meet International Industry standards.</p>
<p>S D International is committed to customer fulfillment by delivering best quality Dyes, Pigments and Chemical Auxiliaries’ products at competitive market prices. S D International is one of the premier and leading dyes exporters and suppliers of high grade and superior quality Pigments products in India to an industry-wide customer base.</p></div>
</div>
<h2>What are Pigments?</h2>
<p>Pigments are colouring matter which is insoluble mostly organic and inorganic extensively used for the coloration of textile material, metal wood, and stone. Pigments have no direct affinity to textile fibers and fixed on textile materials helps in binding agent in the form of a thin coating. The main difference between dyes and pigments are that dyes can dissolve by itself whereas pigments need binder to be able to dissolve with liquid.</p>
<h3>What are the properties of Pigments?</h3>
<ul>
<li>Pigments have very good light fastness, wash fastness and wet fastness.</li>
<li>Pigments have Resistance to acid, bird droppings, leaves and detergent washes for automotive industry.</li>
<li>Pigments have detergents, alkali, and lubricants in chemical plants.</li>
<li>Pigments have Resistance to fruit extracts and detergents for household general industrial plants.</li>
</ul>
<h4>What are the applications of Pigments?</h4>
<ul>
<li>Pigments are used for drugs, foods, and cosmetics.</li>
<li>Pigments are used as water-based ink, high-grade coatings, suitable for all kinds of plastic. Pigments have Resistance to acid, bird droppings, leaves, and detergent washes for the automotive industry.</li>
<li>Pigments have detergents, alkali, and lubricants in chemical plants.</li>
<li>Pigments have Resistance to fruit extracts and detergents for household general industrial plants.</li>
<li>Pigments are used for paints, paint pigments, printing ink, watercolor, pigment printing, plastics coloring, and rubber.</li>
<li>Pigments are used for paint industrial manufacturing alkyd enamel, ink industrial manufacturing peacock blue ink, lacquer, amino baking paint, and transparent paint colors.</li>
</ul>
HTML_PIGMENTS,
            'high-performance-pigments' => <<<'HTML_HIGH_PERFORMANCE_PIGMENTS'
<div class="row">
<div class="col-md-5"></div>
<div class="col-md-7">SD International is one of the leading suppliers, and exporter of High Performance Pigments. SD International offers High Performance Pigments well known for using superior purity chemicals from trusted vendors to meet International Industry standards. S D International is one of the leading High Performance Pigments exporters and suppliers of high grade and superior quality chemical products in India to an industry-wide customer base.</div>
</div>
<h2>High Performance Pigments Supplier</h2>
<p>High performance pigments are quality pigments, are excellence in performance, persistence in application and high value-added economics for all parties in the supply chain. High performance pigments are pigments that exhibit very good to excellent properties of persistence. High performance pigments have resistance to light, heat, humidity, organic solvents, water and detergents.</p>
<h3>Applications of High Performance Pigments</h3>
<p>High performance pigments are widely used when producing plastics that will be exposed to the elements, such as window profiles, PVC pipes, vinyl siding, and gutters, etc.</p>
HTML_HIGH_PERFORMANCE_PIGMENTS,
            'fluorescent-pigments' => <<<'HTML_FLUORESCENT_PIGMENTS'
<div class="row">
<div class="col-md-5"></div>
<div class="col-md-7">SD International is one of the leading supplier, and exporters of Fluorescent Pigments. SD International offers Fluorescent Pigments well known for using superior purity chemicals from trusted vendors to meet International Industry standards. S D International is one of the leading Fluorescent Pigments exporters and suppliers of high grade and superior quality chemical products in India to an industry-wide customer base.</div>
</div>
<h2>Fluorescent Pigments Supplier</h2>
<p><span style="font-weight: 400">Fluorescent Pigments are chemicals largely used in the textile industry for the dyeing purpose of fabrics. Pigments that can be stimulated by light to give brighter and more brilliant colours than conventional pigments are known as fluorescent pigments.</p>
<p><b>Properties of Fluorescent Pigments</b></p>
<ul>
<li style="font-weight: 400"><span style="font-weight: 400">Brilliant shades</span></li>
<li style="font-weight: 400"><span style="font-weight: 400">Excellent dyeing properties</span></li>
<li style="font-weight: 400"><span style="font-weight: 400">Better alkali stability</span></li>
<li style="font-weight: 400"><span style="font-weight: 400">Longer shelf life</span></li>
</ul>
<h3>Applications of Fluorescent Pigments</h3>
<ul>
<li style="font-weight: 400"><span style="font-weight: 400">Solvent based paper coating field.</span></li>
<li style="font-weight: 400"><span style="font-weight: 400">Paints and aerosol coating.</span></li>
<li style="font-weight: 400"><span style="font-weight: 400">Textile Industry.</span></li>
<li style="font-weight: 400"><span style="font-weight: 400">Solvent based silkscreen ink.</span></li>
<li style="font-weight: 400"><span style="font-weight: 400">Water base paper coating.</span></li>
</ul>
HTML_FLUORESCENT_PIGMENTS,
            'naphthols' => <<<'HTML_NAPHTHOLS'
<div class="row">
<div class="col-md-5"></div>
<div class="col-md-7">SD International is one of the leading supplier, and exporter of Napthols. SD International offers Napthols well known for using superior purity chemicals from trusted vendors to meet International Industry standards. S D International is one of the leading Napthols exporters and suppliers of high grade and superior quality chemical products in India to an industry-wide customer base.</div>
</div>
<h2>Napthols Supplier</h2>
<p>Naphthols are also known as certified colours and artificial colours, and can be used in a varied range of combinations to make nearly any colour conceivable for cosmetic products.</p>
<p><strong>Properties of Naphthols:</strong><br/>
1-Naphthol, or α-naphthol, is a fluorescent organic compound with the formula C10H7OH. It is a white solid. These are highly sensitive to heat and moisture and need to be always stored in a cool dry place. Being freely soluble in water, it is used in the dyeing process in two stages. The first stage involves material getting impregnated with naphthol solution. In the second stage, further development takes place with use of a diazotized fast base. When combined chemically with naphthol, it gets absorbed by fiber thus providing insoluble dye. These can be used in different dyeing methods including tub-dip, open beck, jigger, circulating liquor and padding methods where different material to liquor ratio is used in different dyestuff concentrations for achieving defined shades. These dyes are skin friendly and easy to apply.</p>
<h3>Applications of Napthols</h3>
<p><span style="font-weight: 400">Naphthols find wide use in the textile industry in processes involving wax print and African print. Finding wide usage in textile, plastic, chemical and pharmaceutical industries, these when dyeing with naphthols offer economical usage. Further, these are also used in achieving blue, maroon, yellow colour shades that are not possible with other dyes. These dyes possess superior colour fastness properties.</span></p>
<p><strong>These colour bases are widely used in:</strong></p>
<ul>
<li style="font-weight: 400"><span style="font-weight: 400">Textile</span></li>
<li style="font-weight: 400"><span style="font-weight: 400">Chemical</span></li>
<li style="font-weight: 400"><span style="font-weight: 400">Pharmaceutical</span></li>
<li style="font-weight: 400"><span style="font-weight: 400">Plastic</span></li>
</ul>
HTML_NAPHTHOLS,
            'pu-foam-pigments' => <<<'HTML_PU_FOAM_PIGMENTS'
<div class="row">
<div class="col-md-5"></div>
<div class="col-md-7">SD International is one of the leading supplier, and exporters of PU Foam Pigments. SD International offers PU Foam Pigments well known for using superior purity chemicals from trusted vendors to meet International Industry standards. S D International is one of the leading PU Foam Pigments exporters and suppliers of high grade and superior quality chemical products in India to an industry-wide customer base.</div>
</div>
<h2>PU Foam Pigments Supplier</h2>
<p><span style="font-weight: 400">Polyurethane Colorants of very high quality are manufactured for specialized applications by using Pigments and other polymeric raw materials of only reputed makes with most appropriate specification. Intensive in-house development of specialized Colorants is done specially for Polyurethane Products with due consideration of hue, Chroma strength, opacity and of course at value for money price.</span></p>
<p><b>Properties of PU Foam Pigments:</b></p>
<ul>
<li style="font-weight: 400"><span style="font-weight: 400">Excellent compatibility with the polyurethane system with proper binder ingredients.</span></li>
<li style="font-weight: 400"><span style="font-weight: 400">High colour intensity pigment pastes with low loading to get desired colour characteristics.</span></li>
<li style="font-weight: 400"><span style="font-weight: 400">Stable colorants to thermal degradation, chemical attack and radiation.</span></li>
<li style="font-weight: 400"><span style="font-weight: 400">Consistency in colour shades and viscosity.</span></li>
<li style="font-weight: 400"><span style="font-weight: 400">Non-fading and No fogging effects Specially designed color paste for automotive industry.</span></li>
<li style="font-weight: 400"><span style="font-weight: 400">Compatible for both Polyester and Polyether Polyol based PU Systems.</span></li>
<li style="font-weight: 400"><span style="font-weight: 400">High viscosity paste for blending in Polyol to get maximum yields.</span></li>
</ul>
<h3>Applications of PU Foam Pigments</h3>
<ul>
<li style="font-weight: 400"><span style="font-weight: 400">PU Foam Pigments are used for Moulds & Tool Making.</span></li>
<li style="font-weight: 400"><span style="font-weight: 400">PU Foam Pigments are used in Cushions, Foam Bedding, Automobile Industry.</span></li>
<li style="font-weight: 400"><span style="font-weight: 400">PU Foam Pigments are used for Colouring Cast Moulded Components & Injection Moulding.</span></li>
<li style="font-weight: 400"><span style="font-weight: 400">PU Foam Pigments are used for Coatings for pipeline, boats, shoe soles, sports equipment.</span></li>
<li style="font-weight: 400"><span style="font-weight: 400">PU Foam Pigments are used for Sports Surfaces, Roofing & Flooring.</span></li>
</ul>
HTML_PU_FOAM_PIGMENTS,
            'dyes' => <<<'HTML_DYES'
<div class="row">
<div class="col-md-5"></div>
<div class="col-md-7"><p>SD International is one of the leading supplier, and exporters of Dyes. SD International offers Dyes well known for using superior purity chemicals from trusted vendors to meet International Industry standards. S D International is one of the leading Dyes exporters and suppliers of high grade and superior quality chemical products in India to an industry-wide customer base.</p>
</div>
</div>
<h2>Dyes Supplier</h2>
<p><span style="font-weight: 400">Dyes are defined as natural or artificial chemicals used for colouring said fabrics or materials that bond chemically to material which it is applied to or processed with. Dyes are generally applied in H2O solution but can differ with applied materials.</span></p>
<p><span style="font-weight: 400">Dyes are classified by their solubility, dyeing properties and chemical reactions into:</span></p>
<ul>
<li style="font-weight: 400"><span style="font-weight: 400">Basic Dyes</span></li>
<li style="font-weight: 400"><span style="font-weight: 400">Disperse Dyes</span></li>
<li style="font-weight: 400"><span style="font-weight: 400">Solvent Dyes</span></li>
<li style="font-weight: 400"><span style="font-weight: 400">Vat Dyes</span></li>
<li style="font-weight: 400"><span style="font-weight: 400">Acid Dyes</span></li>
<li style="font-weight: 400"><span style="font-weight: 400">Cationic Dyes</span></li>
<li style="font-weight: 400"><span style="font-weight: 400">Direct Dyes</span></li>
<li style="font-weight: 400"><span style="font-weight: 400">Reactive Dyes</span></li>
<li style="font-weight: 400"><span style="font-weight: 400">Metal Complex Solvent Dyes</span></li>
</ul>
<h3>Applications of Dyes</h3>
<p><span style="font-weight: 400">Dyes are</span><span style="font-weight: 400"> used</span><span style="font-weight: 400"> in leather, hemp, bamboo, wood, paper, shading, acrylic, silk, wool, vinegar fibre dyeing, also used in the manufacture colour amylin, solvent dye. </span><span style="font-weight: 400">At </span><span style="font-weight: 400">SD International,</span><span style="font-weight: 400"> we offer these product categories to companies in the sector of plastics, paints and printing inks, textile, wood, leather factories and paper mills across markets to several destinations including India and Indian Subcontinent, East Asia, South East Asia and the Middle East.</span></p>
HTML_DYES,
            'other-products' => <<<'HTML_OTHER_PRODUCTS'
<div class="row">
<div class="col-md-5"></div>
<div class="col-md-7">SD International is one of the leading suppliers, and exporter of Dyeing Chemicals Auxiliaries. SD International offers Dyeing Chemicals Auxiliaries well known for using superior purity chemicals from trusted vendors to meet International Industry standards. S D International is one of the leading Dyeing Chemicals Auxiliaries exporters and suppliers of high grade and superior quality chemical products in India to an industry-wide customer base.</div>
</div>
<h2>Dyeing Chemicals Auxiliaries Supplier</h2>
<p>Chemicals Auxiliaries comprise petroleum downstream products that are further processed for transformation to finished dyes and pigments. Intermediates are specially used for manufacturing of several acid dyes, solvent dyes, pigments, and also as intermediates in some Agro and Pharma Industries.</p>
<h3>Applications of Chemicals Auxiliaries</h3>
<p>Chemicals Auxiliaries find wide use in the textile industry in processes involving wax print and African print. Finding wide usage in textile, plastic, chemical and pharmaceutical industry, these when dyeing with Chemicals Auxiliaries offer economical usage. Further, these are also used in achieving blue, maroon, yellow colour shades that are not possible with other dyestuff. These chemical auxiliaries possess superior colour fastness properties.</p>
<p>Among the main applications of these dye intermediates is in hair dyes. Some popular dye intermediates comprise acid orange, yellow and acid black dyes; basic magenta lumps; malachite green crystal and others.</p>
HTML_OTHER_PRODUCTS,
            'ultra-marine-pigments' => <<<'HTML_ULTRA_MARINE_PIGMENTS'
<p>SD International is a leading manufacturer and supplier of ultramarine pigments, known for their exceptional quality and performance. Our ultramarine pigments are meticulously produced using state-of-the-art manufacturing processes to ensure consistency and purity. Renowned for their intense blue color, our ultramarine pigments are derived from the finest raw materials, resulting in vivid hues that meet the highest industry standards. With a focus on durability and lightfastness, our ultramarine pigments are ideal for a wide range of applications, including paints, coatings, plastics, and cosmetics. Choose SD International for ultramarine pigments that deliver vibrant color and lasting brilliance in every use.</p>
HTML_ULTRA_MARINE_PIGMENTS,
            'liquid-solvent-dyes' => <<<'HTML_LIQUID_SOLVENT_DYES'
<h2>Liquid Solvent Dyes</h2>
<p><b>We manufacture liquid solvent dyes which are used for the colouration of following listed products:-</b></p>
<ul>
<li>Fuels</li>
<li>Diesel</li>
<li>Kerosene</li>
<li>Gasoline</li>
<li>Lubricant</li>
<li>Greases</li>
<li>Oils</li>
<li>Petroleum Products</li>
</ul>
<p>Our dyes are 100% miscible with petroleum products and free from impurities. The quality of the base product remains unchanged after addition of this dyes as it is meant for coloration only.</p>
HTML_LIQUID_SOLVENT_DYES,
            'solvent-dyes' => <<<'HTML_SOLVENT_DYES'
<div class="row">
<div class="col-md-5"></div>
<div class="col-md-7">SD International is one of the leading suppliers, and exporter of Solvent dyes. SD International offers Solvent dyes well known for using superior purity chemicals from trusted vendors to meet International Industry standards. S D International is one of the leading Solvent dyes exporters and suppliers of high grade and superior quality chemical products in India to an industry-wide customer base.</div>
</div>
<h2>Powder Solvent Dyes Supplier</h2>
<p>Powder Solvent dyes are soluble in organic solvents and are regularly used as a solution for organic solvents. Solvent dyes particularly come in red, blue, yellow, and green colours. Red and yellow solvent dyes are generally azo dyes, whereas the green and blue solvent dyes generally belong to anthraquinone dyes.</p>
<h3>Properties of Powder Solvent Dyes</h3>
<p>Powder Solvent Dyes are little polar or bipolar in nature and insoluble in water.<br/>
They form a colloidal solution and do not undergo ionization.<br/>
Powder Solvent Dyes are soluble in nonpolar solutions including in aromatic hydrocarbons, fats, alcohols, waxes, oils, etc.</p>
<p>Powder Solvent dyes enhance colour with good consistency and have almost better lightfastness than other dyes and quality with their solid capacity of dissolving in organic solvents due to granular redisposition.</p>
<h4>Applications of Powder Solvent Dyes</h4>
<p>Powder Solvent dyes are extensively used for printing for marking inks, inkjet inks, gold imitation of metalized polyester films, and glass coloration.<br/>
Used in the pyrotechnics industry for signalling smoke, and in the media industry for magazines and newspapers.<br/>
Powder Solvent dyes are used to produce stains that identify with numerous cell structure components.</p>
<p>PowderSolvent dyes are extensively used in the Plastic Industry, Medical Research / Diagnostics used for nylon, polyester, PMMA, PETP, colour acetates, acrylics, PVC, polystyrene, and styrene monomers.<br/>
Solvent dyes are extensively used for Fibers, Filaments, Wood Stains, Metalized Polyester Films, Food Industry, Hydrocarbon Fuels, and Waxes.</p>
HTML_SOLVENT_DYES,
        ];

        foreach ($updates as $slug => $desc) {
            DB::table('categories')->where('slug', $slug)->update(['description' => $desc]);
        }
    }

    public function down(): void
    {
    }
};
