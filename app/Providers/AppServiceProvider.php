<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Country;
use App\Models\branch;
use App\Models\User;
use App\Models\category;
use App\Models\agent;
use App\Models\lead;
use App\Models\Institute;
use App\Models\visaTypes;
use App\Models\emailTemplate;
use App\Models\application_checklist;
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {


      view()->composer(['*'],function($view){
        $country = Country::all();
        $view->with('country',$country);
      });
      view()->composer(['task','Lead','agents','noApplication','application','contacts','contacts-search','visa','users','clientView'], function ($view) {
        $branch = branch::where('agencyId','=',session('agency'))->get();
        $view->with('branch',$branch);
    });
      view()->composer(['task','Lead','noApplication','application','visa','index','contacts','contacts-search','myvisa','payments','index','clientView'], function ($view) {
        $user = User::Where('userType','!=','Agent')->where('agencyId','=',session('agency'))->get();
        $view->with('user',$user);
    });
      view()->composer(['Lead','noApplication','application','index','contacts','contacts-search'], function ($view) {
        $category = category::where('agencyId','=',session('agency'))->get();
        $view->with('category',$category);
    });
      view()->composer(['application','institute-search','collageInvoices','subAgentInvoices','clientView','instituteDetails'], function ($view) {
        $agent = agent::where('agencyId','=',session('agency'))->get();
        $view->with('agent',$agent);
    });
      view()->composer(['application','visa','sendMail','myvisa','settingMailsend','collageInvoices','subAgentInvoices','task','studentInvoices','generalInvoices','payments','clientView','visaInvoice'], function ($view) {
        $client = lead::where('agencyId','=',session('agency'))->get();
        $view->with('client',$client);
    });
      view()->composer(['application','institute-search','collageInvoices','subAgentInvoices','studentInvoices','generalInvoices','payments','clientView'], function ($view) {
        $institute = Institute::where('agencyId','=',session('agency'))->get();
        $view->with('institute',$institute);
    });
      view()->composer(['Lead','noApplication','application','contacts','contacts-search'], function ($view) {
        $user = User::where('userType' ,'=','Marketing Manager')->where('agencyId','=',session('agency'))->get();
        $view->with('users',$user);
    });
    view()->composer(['visa','myvisa','clientView',],function($view){
        $types = visaTypes::where('agencyId','=',session('agency'))->get();
        $view->with('visaTypes',$types);
    });
    view()->composer(['visa','clientView'],function($view){
        $templated = emailTemplate::where('agencyId','=',session('agency'))->get();
        $view->with('template',$templated);
    });
    view()->composer(['application','clientView'],function($view){
        $templated = application_checklist::where('agencyId','=',session('agency'))->get();
        $view->with('application_checklist',$templated);
    });

    }
}
