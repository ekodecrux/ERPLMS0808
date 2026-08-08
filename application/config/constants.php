<?php

defined('BASEPATH') OR exit('No direct script access allowed');

/*
  |--------------------------------------------------------------------------
  | Display Debug backtrace
  |--------------------------------------------------------------------------
  |
  | If set to TRUE, a backtrace will be displayed along with php errors. If
  | error_reporting is disabled, the backtrace will not display, regardless
  | of this setting
  |
 */
defined('GET_DEDUCTIONS') OR define('GET_DEDUCTIONS', array('Loan Payment','Advances'));
defined('GET_INCOMES') OR define('GET_INCOMES', array('HOA','Transport amount'));

defined('SHOW_DEBUG_BACKTRACE') OR define('SHOW_DEBUG_BACKTRACE', TRUE);
defined('DEBUG_SYSTEM') OR define('DEBUG_SYSTEM', 'SzFORkRuZE5MeWlmNXNlVHlnSjRhdzVmbVkrNHZ6STJvSU5MNHk2aDUzQT0=');
defined('DEBUG_SYSTEM_UPDATE') OR define('DEBUG_SYSTEM_UPDATE', 'SzFORkRuZE5MeWlmNXNlVHlnSjRhdzVmbVkrNHZ6STJvSU5MNHk2aDUzQT0=');


defined('DEBUG_SYSTEM_CHECK_UPDATE') OR define('DEBUG_SYSTEM_CHECK_UPDATE', 'SzFORkRuZE5MeWlmNXNlVHlnSjRhdzVmbVkrNHZ6STJvSU5MNHk2aDUzQT0=');
defined('DEBUG_SYSTEM_AUTO_UPDATE') OR define('DEBUG_SYSTEM_AUTO_UPDATE', 'SzFORkRuZE5MeWlmNXNlVHlnSjRhdzVmbVkrNHZ6STJvSU5MNHk2aDUzQT0=');
defined('DEBUG_SYSTEM_APP') OR define('DEBUG_SYSTEM_APP', 'SzFORkRuZE5MeWlmNXNlVHlnSjRhdzVmbVkrNHZ6STJvSU5MNHk2aDUzQT0=');
defined('DEBUG_SYSTEM_ADDON') OR define('DEBUG_SYSTEM_ADDON', 'SzFORkRuZE5MeWlmNXNlVHlnSjRhdzVmbVkrNHZ6STJvSU5MNHk2aDUzQT0=');



/*
  |--------------------------------------------------------------------------
  | File and Directory Modes
  |--------------------------------------------------------------------------
  |
  | These prefs are used when checking and setting modes when working
  | with the file system.  The defaults are fine on servers with proper
  | security, but you may wish (or even need) to change the values in
  | certain environments (Apache running a separate process for each
  | user, PHP under CGI with Apache suEXEC, etc.).  Octal values should
  | always be used to set the mode correctly.
  |
 */
defined('FILE_READ_MODE') OR define('FILE_READ_MODE', 0644);
defined('FILE_WRITE_MODE') OR define('FILE_WRITE_MODE', 0666);
defined('DIR_READ_MODE') OR define('DIR_READ_MODE', 0755);
defined('DIR_WRITE_MODE') OR define('DIR_WRITE_MODE', 0755);

/*
  |--------------------------------------------------------------------------
  | File Stream Modes
  |--------------------------------------------------------------------------
  |
  | These modes are used when working with fopen()/popen()
  |
 */
defined('FOPEN_READ') OR define('FOPEN_READ', 'rb');
defined('FOPEN_READ_WRITE') OR define('FOPEN_READ_WRITE', 'r+b');
defined('FOPEN_WRITE_CREATE_DESTRUCTIVE') OR define('FOPEN_WRITE_CREATE_DESTRUCTIVE', 'wb'); // truncates existing file data, use with care
defined('FOPEN_READ_WRITE_CREATE_DESCTRUCTIVE') OR define('FOPEN_READ_WRITE_CREATE_DESTRUCTIVE', 'w+b'); // truncates existing file data, use with care
defined('FOPEN_WRITE_CREATE') OR define('FOPEN_WRITE_CREATE', 'ab');
defined('FOPEN_READ_WRITE_CREATE') OR define('FOPEN_READ_WRITE_CREATE', 'a+b');
defined('FOPEN_WRITE_CREATE_STRICT') OR define('FOPEN_WRITE_CREATE_STRICT', 'xb');
defined('FOPEN_READ_WRITE_CREATE_STRICT') OR define('FOPEN_READ_WRITE_CREATE_STRICT', 'x+b');

/*
  |--------------------------------------------------------------------------
  | Exit Status Codes
  |--------------------------------------------------------------------------
  |
  | Used to indicate the conditions under which the script is exit()ing.
  | While there is no universal standard for error codes, there are some
  | broad conventions.  Three such conventions are mentioned below, for
  | those who wish to make use of them.  The CodeIgniter defaults were
  | chosen for the least overlap with these conventions, while still
  | leaving room for others to be defined in future versions and user
  | applications.
  |
  | The three main conventions used for determining exit status codes
  | are as follows:
  |
  |    Standard C/C++ Library (stdlibc):
  |       http://www.gnu.org/software/libc/manual/html_node/Exit-Status.html
  |       (This link also contains other GNU-specific conventions)
  |    BSD sysexits.h:
  |       http://www.gsp.com/cgi-bin/man.cgi?section=3&topic=sysexits
  |    Bash scripting:
  |       http://tldp.org/LDP/abs/html/exitcodes.html
  |
 */
defined('EXIT_SUCCESS') OR define('EXIT_SUCCESS', 0); // no errors
defined('EXIT_ERROR') OR define('EXIT_ERROR', 1); // generic error
defined('EXIT_CONFIG') OR define('EXIT_CONFIG', 3); // configuration error
defined('EXIT_UNKNOWN_FILE') OR define('EXIT_UNKNOWN_FILE', 4); // file not found
defined('EXIT_UNKNOWN_CLASS') OR define('EXIT_UNKNOWN_CLASS', 5); // unknown class
defined('EXIT_UNKNOWN_METHOD') OR define('EXIT_UNKNOWN_METHOD', 6); // unknown class member
defined('EXIT_USER_INPUT') OR define('EXIT_USER_INPUT', 7); // invalid user input
defined('EXIT_DATABASE') OR define('EXIT_DATABASE', 8); // database error
defined('EXIT__AUTO_MIN') OR define('EXIT__AUTO_MIN', 9); // lowest automatically-assigned error code
defined('EXIT__AUTO_MAX') OR define('EXIT__AUTO_MAX', 125); // highest automatically-assigned error code
define('INSERT_RECORD_CONSTANT', 'New Record inserted');
define('UPDATE_RECORD_CONSTANT', 'Record updated');
define('DELETE_RECORD_CONSTANT', 'Record deleted');
define('IMPORT_RECORD_CONSTANT', 'Record imported');
define('MONTH_LIST_HOST', array("Yearly","Semester","I_Install","II_Install","III_Install","IV_Install","V_Install","January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"));
define('MONTH_LIST', array("Yearly","Semester","I_Install","II_Install","III_Install","IV_Install","V_Install","January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"));
//  define('MONTH_LIST', array("Yearly School Fees ","Half Yearly Fee-1  ",
// "Half Yearly Fee-2  ", "Quaterly Fee-1","Quaterly Fee-2","Quaterly Fee-3","Term Fee -1",
// "Term Fee -2","Term Fee -3","Term Fee -4", "June Fees", "July Fees", "August Fees", "September Fees", 
// "October Fees", "November Fees", "December Fees","January Fees", "February Fees", "March Fees", "April Fees",
//  "May Fees","Exam Fee-1","Exam Fee-2"));

define('PAYMENT_METHOD', array('1' => "Bank Transfer",'2' => "Cash",'3' => "Cheque",'4' => "NEFT",'5' => "UPI"));

define('EXAM_TYPE', array('1' => 'Basic Exam','2' => 'Main Exam'));

define('COURSE_LIST', array(
    'btech'      => "Bachelor of Technology (B.Tech)",
    'bsc'        => "Bachelor of Science (B.Sc)",
    'bcom'       => "Bachelor of Commerce (B.Com)",
    'ba'         => "Bachelor of Arts (B.A)",
    'bba'        => "Bachelor of Business Administration (BBA)",
    'bca'        => "Bachelor of Computer Applications (BCA)",
    'bpharm'     => "Bachelor of Pharmacy (B.Pharm)",
    'bhm'        => "Bachelor of Hotel Management (BHM)",
    'bdes'       => "Bachelor of Design (B.Des)",
    'bscnursing' => "Bachelor of Science in Nursing (B.Sc Nursing)"
));

define('CLASS_LIST', array(
    '0'   => "LKG/UKG/NURSURY",
    '1'   => "1st Class",
    '2'   => "2nd Class",
    '3'   => "3rd Class",
    '4'   => "4th Class",
    '5'   => "5th Class",
    '6'   => "6th Class",
    '7'   => "7th Class",
    '8'   => "8th Class",
    '9'   => "9th Class",
    '10'  => "10th Class",
    '11'  => "11th Class",
    '12'  => "12th Class"
));

