# Project 
      https://jsonresume.org/schema  

    create a file called storage/app/private/resume.json

    Create a controller ,which we can read .
        php artisan make:controller ResumeController
    Load the index
    Load the Json file via laravel file system 
         Storage::get('resume.json');
        
        Storage::disk('s3')->get('resume.json');
    What is Facedes
         public function index(Factory $view)
            {
                $resume = Storage::get('resume.json');
        
                dd($resume);
        
                return $view->make('resume');
            }

    config/filesystems.php

    Read from  file system
        public function index(Factory $view)
            {
                $resume = Storage::disk('resumes')->get('resume.json');
        
                dd($resume);
        
                return $view->make('resume');
            }
    - Accessing magical array keys {{ $resume['basics']['name'] }} not good for accessing like that
        Use Data Object /DTO
    eXTRACT TO DATA OBJECT CLASS - JSON
        .public static method 


    AI CURSOR - VS CODE EXTENSION
        Please generate data object classes for the given @resume.json file .I've already started creating them , you cn see an example here @SocialProfile.php . 
        If the parameter is a date value please make it a Carbon instance instead of string .

# ANONYMOUS COMPONENT 
    php artisan make:component Layout --view
