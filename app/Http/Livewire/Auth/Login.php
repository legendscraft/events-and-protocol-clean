<?php

namespace App\Http\Livewire\Auth;

use App\Models\Department;
use App\Models\Role;
use App\Models\User;
use App\Models\UserLogin;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Mockery\Exception;

class Login extends Component
{

    public $email = '';
    public $password = '';
    public $remember_me = false;

    protected $rules = [
        'email' => 'required|email:rfc,dns',
        'password' => 'required|min:6',
    ];

    //This mounts the default credentials for the admin. Remove this section if you want to make it public.
    public function mount()
    {
        if (auth()->user()) {
            return redirect()->intended('/dashboard');
        }
        /*$this->fill([
            'email' => 'admin@volt.com',
            'password' => 'secret',
        ]);*/
    }

    public function login()
    {
        $this->doLDAPLogin($this->email, $this->password);
        /*$credentials = $this->validate();
        if (auth()->attempt(['email' => $this->email, 'password' => $this->password], $this->remember_me)) {
            $user = User::where(['email' => $this->email])->first();
            auth()->login($user, $this->remember_me);
            return redirect()->intended('/dashboard');
        } else {
            return $this->addError('email', trans('auth.failed'));
        }*/
    }

    /*
    * Custom LDAP Login function
    * @author Lkasera
    */
    public function doLDAPLogin($username, $password){

        # .................................... Set the Default Time Zone
        date_default_timezone_set(env('DEFAULT_TIME_ZONE'));

        # .................................... Custom LDAP Login Controller
        $ldap_host = env("LDAP_HOST");
        $ldap_domain = env("STRATHMORE_DOMAIN");
        $ldap_std_domain = env("STUDENTS_DOMAIN");

        if (is_numeric($username)) {
            $ldap_domain = $ldap_std_domain;
        }

        $ad = ldap_connect("ldap://{$ldap_host}") or die('Could not connect to LDAP server.');
        ldap_set_option($ad, LDAP_OPT_PROTOCOL_VERSION, 2);
        ldap_set_option($ad, LDAP_OPT_REFERRALS, 1);
        $bind = @ldap_bind($ad, "{$username}@{$ldap_domain}", $password);

        # Check if User exists in Active Directory
        if ($bind) {
            # These lines are only for student logins, return back with feedback message saying that they are not allowed to login.
            # Note that this code (Login.php) as a whole caters to student logins, hence in the future if they will be eligible to login, just remove/comment out these lines.
            # For context, these comments were added on the 27th of November 2023
            if(is_numeric($username)) {
                return $this->addError('systemFeedback', trans('Sorry, Only Staff Members are Allowed to Sign In!'));
            }
            # ..................Find user in local DB
            $findUser = User::where('username', $username)->get();
            if(empty(array_filter($findUser->toArray()))){

                # If user is not found, check the Web Service and create them
                $arrContextOptions = array(
                    "ssl" => array(
                        "verify_peer" => false,
                        "verify_peer_name" => false,
                    ),
                );
                if (is_numeric($username)) {
                    $user_details_web_service = file_get_contents(env('STUDENT_DATASERVICE_URL') . $username, false, stream_context_create($arrContextOptions));
                } else {
                    $user_details_web_service = file_get_contents(env('STAFF_DATASERVICE_URL') . $username, false, stream_context_create($arrContextOptions));
                }

                # If the Web Service returned user data
                if(!empty($user_details_web_service)){
                    $userRole = Role::where('name', 'BasicUser')->value('id');

                    if (is_numeric($username)) {
                        $student_details = json_decode($user_details_web_service);
                        try{
                            # Create a New Student User
                            $user = new User;
                            $user->last_name = $student_details->surname;
                            $user->other_names = $student_details->otherNames;
                            $user->gender = $student_details->gender;
                            $user->username = $student_details->studentNo;
                            $user->email = $student_details->email;
                            $user->user_type = 2;
                            $user->password = Hash::make($student_details->email);
                            $user->save();
                            $user->attachRole($userRole);

                            # Add this login into the user logins table
                            $user = User::where('username', $student_details->studentNo)->first();
                            Auth::login($user);
                            /*----------------------------*/
                            $userLogin = new UserLogin;
                            $userLogin->user_id = $user->id;
                            $userLogin->login_at = Carbon::parse(date('Y-m-d H:i:s'));
                            $userLogin->created_at = Carbon::parse(date('Y-m-d H:i:s'));
                            $userLogin->updated_at = Carbon::parse(date('Y-m-d H:i:s'));
                            $userLogin->save();
                            /*----------------------------*/
                            return redirect()->intended('/dashboard');
                        }catch(Exception $e){
                            return $this->addError('systemFeedback', trans('The system could not create your account, please contact the system admin.'));
                        }

                    }else{
                        $staff_details = json_decode($user_details_web_service);
                        try {
                            # Create a New Staff User
                            $user = new User;
                            $user->last_name = $staff_details->lastName;
                            $user->other_names = $staff_details->firstName . ' ' . $staff_details->middleName;
                            $user->gender = $staff_details->gender;
                            $user->username = $staff_details->username;
                            $user->email = $staff_details->email;
                            $user->user_type = 1;
                            $user->password = Hash::make($staff_details->email);;
                            $user->save();
                            $user->attachRole($userRole);

                            # Insert User Department
                            $departmentShortName = Department::where(['dept_abbr' => $staff_details->departmentShortName, 'active' => 1])->first();
                            $userDepartment = array(
                                'user_id' => $user->id,
                                'department_id' => $departmentShortName->id
                            );
                            DB::table('user_department')->insert($userDepartment);

                            # Add this login into the user logins table
                            $user = User::where('username', $staff_details->username)->first();
                            Auth::login($user);
                            /*----------------------------*/
                            $userLogin = new UserLogin;
                            $userLogin->user_id = $user->id;
                            $userLogin->login_at = Carbon::parse(date('Y-m-d H:i:s'));
                            $userLogin->created_at = Carbon::parse(date('Y-m-d H:i:s'));
                            $userLogin->updated_at = Carbon::parse(date('Y-m-d H:i:s'));
                            $userLogin->save();
                            /*----------------------------*/
                            return redirect()->intended('/dashboard');
                        }catch(Exception $e){
                            return $this->addError('systemFeedback', trans('The system could not create your account, please contact the system admin.'));
                        }
                    }

                }else{
                    # If not found in the web service
                    return $this->addError('systemFeedback', trans('Your details were not found in our records'));
                }

            }else{

                # ..................If found, login user
                $user = User::where('username', $username)->first();
                if($user->active == 0){
                    return $this->addError('systemFeedback', trans('Your system account is deactivated, please contact the system admin'));
                }
                # Add this login into the user logins table
                Auth::login($user);
                /*----------------------------*/
                $userLogin = new UserLogin;
                $userLogin->user_id = $user->id;
                $userLogin->login_at = Carbon::parse(date('Y-m-d H:i:s'));
                $userLogin->created_at = Carbon::parse(date('Y-m-d H:i:s'));
                $userLogin->updated_at = Carbon::parse(date('Y-m-d H:i:s'));
                $userLogin->save();
                /*----------------------------*/
                return redirect()->intended('/dashboard');
            }

        }else{
            # These lines are only for student logins, return back with feedback message saying that they are not allowed to login.
            # Note that this code (Login.php) as a whole caters to student logins, hence in the future if they will be eligible to login, just remove/comment out these lines.
            # For context, these comments were added on the 27th of November 2023
            if(is_numeric($username)) {
                return $this->addError('systemFeedback', trans('Sorry, Only Staff Members are Allowed to Sign In!'));
            }

            # Check the Web Service for Staff/Students whose details don't exist in the AD
            # They could also not be identified by the AD
            $arrContextOptions = array(
                "ssl" => array(
                    "verify_peer" => false,
                    "verify_peer_name" => false,
                ),
            );

            if(is_numeric($username)){
                try{
                    $user_details_web_service = file_get_contents(env('STUDENT_DATASERVICE_URL').$username, false, stream_context_create($arrContextOptions));
                }catch(Exception $e){
                    return $this->addError('systemFeedback', trans('Could not establish connection to neither the Active Directory nor the Web Service'));
                }
            }else{
                try{
                    $user_details_web_service = file_get_contents(env('STAFF_DATASERVICE_URL').$username, false, stream_context_create($arrContextOptions));
                }catch(Exception $e){
                    return $this->addError('systemFeedback', trans('Could not establish connection to neither the Active Directory nor the Web Service'));
                }
            }

            if(is_numeric($username)){
                $user_details = json_decode($user_details_web_service);
                $userLoginID = '';
                if(!is_null($user_details)){
                    $userLoginID = $user_details->studentNo;
                }
            }else{
                $user_details = json_decode($user_details_web_service);
                $userLoginID = '';
                if(!is_null($user_details)){
                    $userLoginID = $user_details->username;
                }else{
                    # If the username is an email, make it the userLoginID
                    if(filter_var($username, FILTER_VALIDATE_EMAIL)){
                        $userLoginID = $username;
                    }
                }
            }

            if(empty($userLoginID)){
                return $this->addError('systemFeedback', trans('Your details were not found in our records'));
            }

            # Check for Other Users (Neither Staff nor Student)
            # $user = User::where('email',$username)->first();
            $user = User::where('username',$userLoginID)->first();
            if(is_null($user)){
                return $this->addError('systemFeedback', trans('Your details were not found in our records'));
            }
            if(Hash::check($password, $user->password)){
                Auth::login($user);
                /*----------------------------*/
                $userLogin = new UserLogin;
                $userLogin->user_id = $user->id;
                $userLogin->login_at = Carbon::parse(date('Y-m-d H:i:s'));
                $userLogin->created_at = Carbon::parse(date('Y-m-d H:i:s'));
                $userLogin->updated_at = Carbon::parse(date('Y-m-d H:i:s'));
                $userLogin->save();
                /*----------------------------*/
                return redirect()->intended('/dashboard');
            }
            return $this->addError('systemFeedback', trans('Invalid credentials'));
        }
    }

    public function render()
    {
        return view('livewire.auth.login');
    }
}
