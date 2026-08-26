<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PageSection;
use App\Support\Uploads;
use Illuminate\Http\Request;

class CustomizationController extends Controller
{
    /**
     * Editable pages and the schema for each of their sections.
     * `fields` = simple section columns; `extra` = flat keys in the JSON bag;
     * `repeatable` = an array of repeating rows stored in the JSON bag.
     */
    public static function schema(): array
    {
        return [
            'home' => [
                'label' => 'Homepage',
                'icon' => 'ti-home',
                'sections' => [
                    'hero' => ['label' => 'Hero Slider', 'fields' => [], 'repeatable' => [
                        'key' => 'slides', 'label' => 'Slides',
                        'fields' => ['image' => 'image', 'tag' => 'text', 'title' => 'text', 'text' => 'textarea', 'button_text' => 'text', 'button_link' => 'text'],
                    ]],
                    'about' => ['label' => 'About Section', 'fields' => ['subtitle', 'title', 'body', 'image', 'button_text', 'button_link'],
                        'extra' => ['right_text' => 'textarea', 'quoter_name' => 'text', 'quoter_role' => 'text', 'signature' => 'image']],
                    'features' => ['label' => 'Feature Highlights', 'fields' => ['title', 'image', 'button_text', 'button_link'], 'repeatable' => [
                        'key' => 'items', 'label' => 'Feature Items',
                        'fields' => ['icon' => 'text', 'title' => 'text', 'text' => 'textarea'],
                    ]],
                    'services' => ['label' => 'Practice Areas', 'fields' => ['subtitle', 'title', 'body', 'image'],
                        'extra' => ['quote' => 'textarea', 'quote_author' => 'text', 'quote_role' => 'text']],
                    'case_studies' => ['label' => 'Case Studies', 'fields' => ['subtitle', 'title', 'body']],
                    'testimonials' => ['label' => 'Testimonials', 'fields' => ['subtitle', 'title', 'body']],
                    'cta' => ['label' => 'Call To Action', 'fields' => ['subtitle', 'title', 'image', 'button_text', 'button_link'],
                        'extra' => ['background_image' => 'image']],
                    'team' => ['label' => 'Team', 'fields' => ['subtitle', 'title', 'body']],
                    'contact' => ['label' => 'Contact Form', 'fields' => ['subtitle', 'title', 'body', 'image'],
                        'extra' => ['note' => 'text']],
                    'blog' => ['label' => 'Blog Insights', 'fields' => ['subtitle', 'title', 'body']],
                ],
            ],
            'about' => [
                'label' => 'About Us Page',
                'icon' => 'ti-info-alt',
                'sections' => [
                    'banner' => ['label' => 'Page Banner', 'fields' => ['title', 'subtitle', 'image']],
                    'about' => ['label' => 'About Section', 'fields' => ['subtitle', 'title', 'button_text', 'button_link'],
                        'extra' => ['col1' => 'textarea', 'col2' => 'textarea', 'col3' => 'textarea']],
                    'features' => ['label' => 'Feature Highlights', 'fields' => ['title', 'image', 'button_text', 'button_link'], 'repeatable' => [
                        'key' => 'items', 'label' => 'Feature Items',
                        'fields' => ['icon' => 'text', 'title' => 'text', 'text' => 'textarea'],
                    ]],
                    'history' => ['label' => 'Our History / Story', 'fields' => ['subtitle', 'title', 'body'], 'repeatable' => [
                        'key' => 'milestones', 'label' => 'Milestones',
                        'fields' => ['year' => 'text', 'event' => 'text', 'text' => 'textarea'],
                    ]],
                    'cta' => ['label' => 'Call To Action', 'fields' => ['subtitle', 'title', 'image', 'button_text', 'button_link'],
                        'extra' => ['background_image' => 'image']],
                ],
            ],
            'practice-areas' => [
                'label' => 'Practice Areas Page',
                'icon' => 'ti-briefcase',
                'sections' => [
                    'banner' => ['label' => 'Page Banner', 'fields' => ['title', 'subtitle', 'image']],
                    'intro' => ['label' => 'Section Intro', 'fields' => ['subtitle', 'title', 'body'],
                        'extra' => ['quote' => 'textarea', 'quote_author' => 'text', 'quote_role' => 'text']],
                ],
            ],
            'attorneys' => [
                'label' => 'Attorneys Page',
                'icon' => 'ti-user',
                'sections' => [
                    'banner' => ['label' => 'Page Banner', 'fields' => ['title', 'subtitle', 'image']],
                    'intro' => ['label' => 'Section Intro', 'fields' => ['subtitle', 'title', 'body']],
                ],
            ],
            'case-studies' => [
                'label' => 'Case Results Page',
                'icon' => 'ti-medall',
                'sections' => [
                    'banner' => ['label' => 'Page Banner', 'fields' => ['title', 'subtitle', 'image']],
                    'intro' => ['label' => 'Section Intro', 'fields' => ['subtitle', 'title', 'body']],
                ],
            ],
            'testimonials' => [
                'label' => 'Testimonials Page',
                'icon' => 'ti-comments',
                'sections' => [
                    'banner' => ['label' => 'Page Banner', 'fields' => ['title', 'subtitle', 'image']],
                    'intro' => ['label' => 'Section Intro', 'fields' => ['subtitle', 'title', 'body']],
                ],
            ],
            'blog' => [
                'label' => 'Blog Page',
                'icon' => 'ti-write',
                'sections' => [
                    'banner' => ['label' => 'Page Banner', 'fields' => ['title', 'subtitle', 'image']],
                    'intro' => ['label' => 'Section Intro', 'fields' => ['subtitle', 'title', 'body']],
                ],
            ],
            'faqs' => [
                'label' => 'FAQs Page',
                'icon' => 'ti-help',
                'sections' => [
                    'banner' => ['label' => 'Page Banner', 'fields' => ['title', 'subtitle', 'image']],
                    'intro' => ['label' => 'Section Intro', 'fields' => ['subtitle', 'title', 'body']],
                ],
            ],
            'contact' => [
                'label' => 'Contact Page',
                'icon' => 'ti-email',
                'sections' => [
                    'banner' => ['label' => 'Page Banner', 'fields' => ['title', 'subtitle', 'image']],
                    'form'   => ['label' => 'Contact Form Heading', 'fields' => ['subtitle', 'title', 'body']],
                    'info'   => ['label' => 'Contact Information', 'fields' => [],
                        'extra' => ['address' => 'text', 'email' => 'text', 'phone' => 'text', 'hours' => 'text', 'map_url' => 'text']],
                ],
            ],
            'careers' => [
                'label' => 'Careers Page',
                'icon' => 'ti-briefcase',
                'sections' => [
                    'banner' => ['label' => 'Page Banner', 'fields' => ['title', 'subtitle', 'image']],
                    'intro'  => ['label' => 'Section Intro', 'fields' => ['subtitle', 'title', 'body']],
                ],
            ],
            'locations' => [
                'label' => 'Office Locations Page',
                'icon' => 'ti-location-pin',
                'sections' => [
                    'banner' => ['label' => 'Page Banner', 'fields' => ['title', 'subtitle', 'image']],
                    'intro'  => ['label' => 'Section Intro', 'fields' => ['subtitle', 'title', 'body']],
                ],
            ],
            'resources' => [
                'label' => 'Downloads & Resources Page',
                'icon' => 'ti-files',
                'sections' => [
                    'banner' => ['label' => 'Page Banner', 'fields' => ['title', 'subtitle', 'image']],
                    'intro'  => ['label' => 'Section Intro', 'fields' => ['subtitle', 'title', 'body']],
                ],
            ],
            'consultation' => [
                'label' => 'Free Consultation Page',
                'icon' => 'ti-calendar',
                'sections' => [
                    'banner' => ['label' => 'Page Banner', 'fields' => ['title', 'subtitle', 'image']],
                    'form'   => ['label' => 'Form Heading', 'fields' => ['subtitle', 'title', 'body']],
                    'widget' => ['label' => '"Why Choose Us" Widget', 'fields' => ['title'],
                        'extra' => ['point1' => 'text', 'point2' => 'text', 'point3' => 'text', 'point4' => 'text']],
                ],
            ],
        ];
    }

    /** Helper: a page that only exposes an editable banner. */
    protected static function bannerOnly(string $label, string $icon): array
    {
        return [
            'label' => $label,
            'icon' => $icon,
            'sections' => [
                'banner' => ['label' => 'Page Banner', 'fields' => ['title', 'subtitle', 'image']],
            ],
        ];
    }

    public function index()
    {
        return view('admin.customization.index', ['pages' => static::schema()]);
    }

    public function edit(string $page)
    {
        $schema = static::schema();
        abort_unless(isset($schema[$page]), 404);

        $meta = $schema[$page];

        // Ensure a row exists for every section in the schema so the form can render it.
        foreach ($meta['sections'] as $key => $cfg) {
            PageSection::firstOrCreate(
                ['page_key' => $page, 'section_key' => $key],
                ['is_active' => true, 'sort_order' => array_search($key, array_keys($meta['sections']))]
            );
        }

        return view('admin.customization.edit', [
            'page' => $page,
            'meta' => $meta,
            'sections' => PageSection::forPage($page),
        ]);
    }

    public function updateSection(Request $request, PageSection $section)
    {
        $schema = static::schema();
        $cfg = $schema[$section->page_key]['sections'][$section->section_key] ?? [];

        $payload = [];

        // Simple section columns
        foreach (($cfg['fields'] ?? []) as $field) {
            if ($field === 'image') {
                $payload['image'] = $this->resolveImage($request, 'image', $section->image);
            } else {
                $payload[$field] = $request->input($field);
            }
        }

        // Flat extra keys
        $extra = $section->extra ?? [];
        foreach (($cfg['extra'] ?? []) as $key => $type) {
            if ($type === 'image') {
                $extra[$key] = $this->resolveImage($request, "extra_{$key}", $extra[$key] ?? null);
            } else {
                $extra[$key] = $request->input("extra.{$key}");
            }
        }

        // Repeatable rows
        if (isset($cfg['repeatable'])) {
            $rk = $cfg['repeatable']['key'];
            $rows = [];
            $input = $request->input("rows", []);
            foreach ($input as $i => $row) {
                $built = [];
                foreach ($cfg['repeatable']['fields'] as $fk => $ftype) {
                    if ($ftype === 'image') {
                        // Flat field name (rowfile_<i>_<field>) avoids the nested-array
                        // multipart bug that resets connections on the PHP dev server.
                        $field = "rowfile_{$i}_{$fk}";
                        $file = $request->file($field);
                        $built[$fk] = $file
                            ? Uploads::storePublicImage($file, $field, 'uploads/sections')
                            : ($row[$fk] ?? null);
                    } else {
                        $built[$fk] = $row[$fk] ?? null;
                    }
                }
                // skip completely empty rows
                if (collect($built)->filter()->isNotEmpty()) {
                    $rows[] = $built;
                }
            }
            $extra[$rk] = array_values($rows);
        }

        $payload['extra'] = $extra;
        $payload['is_active'] = $request->boolean('is_active');

        $section->update($payload);

        return back()->with('success', ($cfg['label'] ?? 'Section').' updated.');
    }

    public function toggle(PageSection $section)
    {
        $section->update(['is_active' => ! $section->is_active]);
        return back()->with('success', 'Section '.($section->is_active ? 'activated' : 'deactivated').'.');
    }

    protected function resolveImage(Request $request, string $field, ?string $current): ?string
    {
        if ($request->hasFile($field)) {
            return Uploads::storePublicImage($request->file($field), $field, 'uploads/sections');
        }
        return $current;
    }
}
