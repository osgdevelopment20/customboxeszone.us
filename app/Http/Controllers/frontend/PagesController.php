<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\OrderStoreRequest;
use App\Http\Requests\GetQuoteRequest;
use App\Jobs\SendQuoteEmailJob;
use App\Mail\OrderMail;
use App\Mail\QuoteMail;
use App\Mail\PriceMatchMail;
use App\Models\NewsLetter;
use App\Models\Blog;
use App\Models\Category;
use App\Models\CbdCategory;
use App\Models\CbdProduct;
use App\Models\PriceMatch;
use App\Models\Contact;
use App\Models\Order;
use App\Models\Product;
use App\Models\Quote;
use App\Models\User;
use App\Services\CartService;
use App\Services\GoogleReviewsService;
use Artesaos\SEOTools\Facades\SEOTools;
use Artesaos\SEOTools\Facades\TwitterCard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Intervention\Image\Facades\Image;
use GuzzleHttp\Client;
use Session;
use Spatie\SchemaOrg\Schema;
use Spatie\SchemaOrg\Graph;
use Spatie\SchemaOrg\MultiTypedEntity;

class PagesController extends Controller
{

    public function storageLink()
    {
        dd('tets');
    }


    public function OptimizeClear()
    {
        Artisan::call('optimize:clear');
        return response()->json(['status' => 'Optimize cleared successfully']);
    }

       private function seoMetaData($title,$description,$keywords,$url,$image=null,$meta=null): void

    {
        // Basic SEO
        SEOTools::setTitle($title);
        SEOTools::setDescription($description);
        SEOTools::setCanonical($url);

        // OpenGraph
        SEOTools::opengraph()->setTitle($title);
        SEOTools::opengraph()->setDescription($description);
        SEOTools::opengraph()->setSiteName(config('app.name'));
        SEOTools::opengraph()->setUrl($url);
        SEOTools::opengraph()->addProperty('type', 'website');
        SEOTools::opengraph()->addProperty('locale', 'en_US');
        SEOTools::opengraph()->addProperty('image:alt', config('app.name'));
        SEOTools::opengraph()->addImage($image ?? asset('og_image.jpeg'));

        // Twitter Card
        TwitterCard::setType('summary_large_image');
        TwitterCard::setTitle($title);
        TwitterCard::setDescription($description);
        TwitterCard::setUrl($url);
        TwitterCard::setImage($image ?? asset('og_image.jpeg'));
        TwitterCard::setSite('@yourtwitterhandle'); // Add your Twitter handle

        // Additional Meta Tags
        SEOTools::metatags()->addMeta('author', config('app.name'));
        SEOTools::metatags()->addMeta('robots', $meta === null ? 'index, follow' : 'noindex, nofollow');
        SEOTools::metatags()->setKeywords([
            $keywords
        ]);
    }

    public function AllCategories()
    {
        $this->seoMetaData(
            'Box By Industries',
            sys_settings('site_meta_description'),
            sys_settings('meta_site_keywords'),
            route('allcategories')
        );

        $categories = Category::Where('parent_id', '=', '0')->get();

        // for list schema
        $itemList = Schema::itemList();
        $itemListElements = [];
        $itemListElements[] = Schema::listItem()
            ->position(1)
            ->name('Home')
            ->item(route('index'));

        $itemListElements[] = Schema::listItem()
            ->position(2)
            ->name('Box by industry')
            ->item(route('allcategories'));

        foreach ($categories as $index => $category) {
            $itemListElements[] = Schema::listItem()
                ->position($index + 3)
                ->name($category->title)
                ->item(route('page', $category->slug));
        }

        $itemList->itemListElement($itemListElements);
        $data['listSchema'] = $itemList->toScript();


        // breadcrumb schema
        $breadcrumbSchema = [
            "@context" => "https://schema.org/",
            "@type" => "BreadcrumbList",
            "itemListElement" => [
                [
                    "@type" => "ListItem",
                    "position" => 1,
                    "name" => "Home",
                    "item" => route('index')
                ],
                [
                    "@type" => "ListItem",
                    "position" => 2,
                    "name" => "Box By Industry",
                    "item" => route('allcategories')
                ]
            ]
        ];

        $data['breadcrumbScript']  = '<script type="application/ld+json">' . json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) . '</script>';

        // for webpage schema
          $data['schemaWebPage']  = Schema::webPage()
            ->name('Box By Industry')
            ->description(sys_settings('meta_site_description'))
            ->url(route('index'))
            ->identifier(route('index') . "#webpage")
            ->inLanguage('en-US');


        $AllCategoriesBreadcrumb = "  <a  style='color:#E62A16;' href='" . route('index') . "'>Home</a> / <a style='color:#757474;' href=" . route('allcategories') . ">Box By Industry</a>";
        return view('site.pages.all-categories', compact('AllCategoriesBreadcrumb','categories','data'));
    }
    /**
     * Browse every published box, grouped by category.
     */
    public function AllProducts()
    {
        $this->seoMetaData(
            'All Custom Packaging Boxes - ' . config('app.name'),
            sys_settings('site_meta_description'),
            sys_settings('meta_site_keywords'),
            route('allproducts')
        );

        $breadcrumb = sprintf(
            '<a style="color:#E62A16;" href="%s">Home</a> / <a style="color:#757474;" href="#">All Products</a>',
            route('index')
        );

        return view('site.pages.all-products', ['AllProductBreadcrumb' => $breadcrumb]);
    }




    public function ThankYou()
    {
        $this->seoMetaData(
            sys_settings('site_meta_title'),
            sys_settings('site_meta_description'),
            sys_settings('meta_site_keywords'),
            route('thankyou')
        );
        return view('site.pages.thankyou');
    }



   public function BlogPage()
    {
        $this->seoMetaData(
            sys_settings('blogs_meta_title'),
            sys_settings('blogs_meta_description'),
            sys_settings('meta_site_keywords'),
            route('blog.page')
        );
        $blogs = Blog::latest()->get();

        // Create Blog Schema
        $blogSchema = Schema::blog()
            ->name(sys_settings('blogs_meta_title'))
            ->description(sys_settings('blogs_meta_description'))
            ->url(route('blog.page'))
            ->publisher(
                Schema::organization()
                    ->name(config('app.name'))
                    ->logo(asset('logo.svg'))
            );

        // Create Blog Posting Schema for each blog
        $blogPosts = [];
        foreach ($blogs as $blog) {
            $blogPosts[] = Schema::blogPosting()
                ->headline($blog->title)
                ->description($blog->meta_description)
                ->articleBody($blog->meta_description)
                ->url(route('blog.detail', $blog->slug))
                ->image(asset('blogs/'.$blog->blog_image))
                ->datePublished($blog->created_at ? $blog->created_at->toIso8601String() : now()->toIso8601String())
                ->dateModified($blog->updated_at ? $blog->updated_at->toIso8601String() : now()->toIso8601String())
                ->author(
                    Schema::person()
                        ->name(config('app.name'))
                );
        }

        $blogSchema->blogPost($blogPosts)->toScript();

        return view('site.pages.blogs', compact('blogs','blogSchema'));
    }

    public function BlogDetail($slug)
    {

        $blog = Blog::where('slug', $slug)->first();

        if (!$blog) {
            abort(404, 'Blog post not found');
        }

        $recent_blog = Blog::latest()->take(10)->get();

        $this->seoMetaData(
            $blog->title,
            $blog->meta_description,
            sys_settings('meta_site_keywords'),
            route('blog.detail', $blog->slug),
            asset('blogs/'.$blog->blog_image)
        );

        // Create Blog Post Schema
        $blogSchema = Schema::blogPosting()
            ->headline($blog->title)
            ->description($blog->meta_description)
            ->articleBody($blog->meta_description)
            ->url(route('blog.detail', $blog->slug))
            ->image(asset('blogs/'.$blog->blog_image))
            ->datePublished($blog->created_at ? $blog->created_at->toIso8601String() : now()->toIso8601String())
            ->dateModified($blog->updated_at ? $blog->updated_at->toIso8601String() : now()->toIso8601String())
            ->author(
                Schema::person()
                    ->name( config('app.name'))
            )
            ->publisher(
                Schema::organization()
                    ->name(config('app.name'))
                    ->logo(asset('logo.svg'))
            );
        $blogSchema->toScript();


        return view('site.pages.blog-detail', compact('blog', 'recent_blog','blogSchema'));

    }

    public function AboutUs()
    {

        $this->seoMetaData(
            sys_settings('about_meta_title'),
            sys_settings('about_meta_description'),
            sys_settings('meta_site_keywords'),
            route('aboutUs')
        );
        return view('site.pages.about');
    }

    public function SecurityAndPrivacy()
    {
        $this->seoMetaData(
            sys_settings('policy_meta_title'),
            sys_settings('policy_meta_description'),
            sys_settings('meta_site_keywords'),
            route('SecurityAndPrivacy')
        );
        return view('site.pages.policy', ['policy' => 'privacy']);
    }

    public function TermsAndCondition()
    {
        $this->seoMetaData(
            sys_settings('tnc_meta_title'),
            sys_settings('tnc_meta_description'),
            sys_settings('meta_site_keywords'),
            route('termsAndCondition')
        );
        return view('site.pages.policy', ['policy' => 'terms']);
    }

    public function refundPolicy()
    {
        $this->seoMetaData(
            sys_settings('refund_policy_meta_title'),
            sys_settings('refund_policy_meta_description'),
            sys_settings('meta_site_keywords'),
            route('refundPolicy')
        );
        return view('site.pages.policy', ['policy' => 'refund']);
    }

    public function ReturnPolicy()
    {
        return redirect()->route('refundPolicy', status: 301);
    }

    public function ShippingPolicy()
    {
        $this->seoMetaData(
            sys_settings('shipping_policy_meta_title', 'Shipping Policy | ' . config('app.name')),
            sys_settings('shipping_policy_meta_description', 'Shipping timelines, production handling, delivery areas, and freight notes for custom packaging orders.'),
            sys_settings('meta_site_keywords'),
            route('shippingPolicy')
        );
        return view('site.pages.policy', ['policy' => 'shipping']);
    }

    public function ContactUs()
    {
        $this->seoMetaData(
            sys_settings('contact_meta_title'),
            sys_settings('contact_meta_description'),
            sys_settings('meta_site_keywords'),
            route('contactUs')
        );
        return view('site.pages.contact');
    }

    public function FAQ()
    {
        $this->seoMetaData(
            sys_settings('faqs_meta_title'),
            sys_settings('faqs_meta_description'),
            sys_settings('meta_site_keywords'),
            route('faq')
        );
        return view('site.pages.faq');
    }



// not releated to this site

    /**
     * Old /box-by-industry/{slug} URLs. Their views never existed (the page returned a 500),
     * so send them to the category's own page at /{slug}.
     */
    public function SubCategory($slug)
    {
        $category = Category::where('slug', $slug)->first();
        abort_unless($category, 404);

        return redirect()->route('page', $category->slug, 301);
    }

    /**
     * Old /box-by-industry/{category}/{subcategory} URLs: redirect to /{subcategory}.
     * The API route passes only the subcategory slug, hence the optional second argument.
     */
    public function ProductByCategory($categorySlug, $subcategorySlug = null)
    {
        $category = Category::where('slug', $subcategorySlug ?? $categorySlug)->first();
        abort_unless($category, 404);

        return redirect()->route('page', $category->slug, 301);
    }


    public function Offer()
    {
        return view('frontend.pages.offer');
    }
    public function StoreOrder(OrderStoreRequest $request)
    {
        $order = new Order();
        $order->name = isset($request->name) ? $request->name : '';
        $order->email = $request->email;
        $order->phone = $request->phone;
        $order->length = isset($request->length) ? $request->length : '';
        $order->depth = isset($request->depth) ? $request->depth : '';
        $order->width = isset($request->width) ? $request->width : '';
        $order->colors = isset($request->colors) ? $request->colors : '';
        $order->units = isset($request->units) ? $request->units : '';
        $order->quantity = isset($request->quantity) ? $request->quantity : '';
        $order->quantity2 = isset($request->quantity2) ? $request->quantity2 : '';
        $order->quantity3 = isset($request->quantity3) ? $request->quantity3 : '';
        $order->stock = isset($request->stock) ? $request->stock : '';
        $order->notes = isset($request->notes) ? $request->notes : '';
        $order->box_style = isset($request->box_style) ? $request->box_style : '';
        $order->product_image = isset($request->product_front_image) ? $request->product_front_image : '';
        $order->product_name = isset($request->product_name) ? $request->product_name : '';
        $order->product_title = isset($request->product_title) ? $request->product_title : '';
        $order->order_status = 1;

        if ($request->hasFile('art_desgin')) {
            $image = $request->file('art_desgin');
            $extension = $image->getClientOriginalExtension();
            $filename = rand(111, 99999) . '.' . $extension;
            $image_path = 'frontend/banner/' . $filename;
            Image::make($image)->resize(300, 300)->save($image_path);
            $order->art_desgin = $filename;
        }
        if ($request->otherproduct == null) {
            $otherproduct = [];

        } else {

            $otherproduct = $request->otherproduct;
            $products_data = [];
            foreach ($otherproduct as $pro) {
                $products_data[] = $pro;
            }


            $order->otherproduct = json_encode($products_data);
        }


        $token = $request->input('g-recaptcha-response');

        if ($token) {
            $client = new Client();
            $response = $client->post('https://www.google.com/recaptcha/api/siteverify', [
                'form_params' => array(
                    'secret'   => sys_settings('recaptcha_secret_key'),
                    'response' => $token
                )
            ]);
            $results = json_decode($response->getBody()->getContents());

            if ($results->success) {

                $order->save();
                try {
                    Mail::to(config('app.to_mail'))->send(new OrderMail($order));
                } catch (\Exception $exception) {
                    Log::error($exception->getMessage());
                }
                return redirect()->route('thankyou')->with('success', 'Quote Send Successfully');

            } else {
                return redirect()->back()->with('error', 'Please Check ReCaptcha');
            }

        } else {
            return redirect()->back()->with('error', 'Please Check ReCaptcha');
        }

    }
    public function StoreContactUs(GetQuoteRequest $request)
    {

        $quote = new Quote();
        $quote->name = $request->name;
        $quote->phone = $request->phone;
        $quote->email = $request->email;
        $quote->specification = $request->specification;
        $token = $request->input('g-recaptcha-response');
        if ($token) {
            $client = new Client();
            $response = $client->post('https://www.google.com/recaptcha/api/siteverify', [
                'form_params' => array(
                    'secret'   => sys_settings('recaptcha_secret_key'),
                    'response' => $token
                )
            ]);
            $results = json_decode($response->getBody()->getContents());

            if ($results->success) {

                $quote->save();
                try {

                    dispatch(new SendQuoteEmailJob($quote));

                } catch (\Exception $exception) {
                    Log::error($exception->getMessage());
                }
                return redirect()->route('thankyou')->with('success', 'Your Quote Sent Successfully Our Representative Will Connect You Soon Thank You...');


            } else {
                return redirect()->back()->with('error', 'Please Check ReCaptcha');
            }

        } else {
            return redirect()->back()->with('error', 'Please Check ReCaptcha');
        }

    }

    public function StoreNewsLetter(Request $request)
    {

        if ($request->ajax()) {


            //  dd($request->sub_email);
            $sub_count = NewsLetter::where('email', $request->sub_email)->count();

            if ($sub_count > 0) {

                echo "exits";
            } else {

                $newsletter = new NewsLetter();
                $newsletter->email = $request->sub_email;
                $newsletter->status = 1;
                // dd($newsletter);
                $newsletter->save();
                echo "saved";

            }

        }

    }


    public function priceMatch()
    {

        return view('frontend.pages.price-match');
    }
    public function SavePriceMatchData(Request $request)
    {

        $price_match = new PriceMatch();
        $price_match->name = isset($request->f_name) ? $request->f_name : '';
        $price_match->l_name = isset($request->l_name) ? $request->l_name : '';
        $price_match->email = isset($request->email) ? $request->email : '';
        $price_match->phone = isset($request->phone) ? $request->phone : '';
        $price_match->company = isset($request->company) ? $request->company : '';
        $price_match->country = isset($request->country) ? $request->country : '';
        $price_match->message = isset($request->message) ? $request->message : '';

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $extension = $image->getClientOriginalExtension();
            $filename = rand(111, 99999) . '.' . $extension;
            $image_path = 'frontend/pricematch/' . $filename;
            Image::make($image)->resize(500, 500)->save($image_path);
            $price_match->image = $filename;
        }

        if ($request->info == null) {
            $info = [];
        } else {
            $info = $request->info;
            $info_data = [];
            foreach ($info as $pro) {
                $info_data[] = $pro;
            }
            $price_match->info = json_encode($info_data);
        }

        $token = $request->input('g-recaptcha-response');
        if ($token) {
            $price_match->save();
            //   \Session::put('price', $price_match);


            try {

                Mail::to(config('app.to_mail'))->send(new PriceMatchMail($price_match));
            } catch (\Exception $exception) {

                Log::error($exception->getMessage());
            }

            return redirect()->route('thankyou');

        } else {
            return redirect()->back()->with('success', 'Please Check the ReCaptcha');

        }
    }

    public function GetQuote()
    {
        // Get categories for the dropdown menus using the correct column names
        $byIndustries = Category::where('by_industry', 1)->where('status', 1)->get();
        $byMaterials = Category::where('by_material', 1)->where('status', 1)->get();
        $byStyles = Category::where('by_style', 1)->where('status', 1)->get();

        $this->seoMetaData(
            'Instant Quote for Custom Boxes | ' . config('app.name'),
            'Get an instant quote for custom printed boxes. Choose your box style, size, material and quantity and we will send your price within 24 hours.',
            sys_settings('meta_site_keywords'),
            url('instant-quote')
        );

        return view('site.pages.instant-quote', compact('byIndustries', 'byMaterials', 'byStyles'));
    }

    public function GetQuotepage()
    {

        $this->seoMetaData(
            sys_settings('site_meta_title'),
            sys_settings('site_meta_description'),
            sys_settings('meta_site_keywords'),
            route('cart.quote'),
            null,
            'noindex, nofollow'
        );
        return view('site.pages.get-quotes');
    }

    /**
     * Cart - review the boxes configured on the product pages.
     */
    public function CartPage()
    {
        $this->seoMetaData(
            'Your Cart - ' . config('app.name'),
            'Review the custom boxes you have configured before requesting your quote.',
            sys_settings('meta_site_keywords'),
            route('cart.quote'),
            null,
            'noindex, nofollow'
        );

        $breadcrumb = sprintf(
            '<a style="color:#E62A16;" href="%s">Home</a> / <a style="color:#757474;" href="#">Cart</a>',
            route('index')
        );

        return view('site.pages.cart', ['CartBreadcrumb' => $breadcrumb]);
    }

    /**
     * Checkout - contact details for the order. An empty cart has nothing to
     * check out, so send the customer back to the cart.
     */
    public function CheckoutPage(CartService $cart)
    {
        if ($cart->isEmpty()) {
            return redirect()->route('cart.quote');
        }

        $this->seoMetaData(
            'Checkout - ' . config('app.name'),
            'Confirm your details and submit your custom packaging order.',
            sys_settings('meta_site_keywords'),
            route('checkout.page'),
            null,
            'noindex, nofollow'
        );

        $breadcrumb = sprintf(
            '<a style="color:#E62A16;" href="%s">Home</a> / ' .
            '<a style="color:#E62A16;" href="%s">Cart</a> / ' .
            '<a style="color:#757474;" href="#">Checkout</a>',
            route('index'),
            route('cart.quote')
        );

        return view('site.pages.checkout', ['CheckoutBreadcrumb' => $breadcrumb]);
    }


}
