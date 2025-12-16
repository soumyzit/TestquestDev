<?php
#########################
#						#
#  English Language		#
#						#
#########################


//------Faculty PAGE-------


define('TI_MAIN_HEADING_FACULTY','Manage Faculty');
define('TI_SUB_HEADING1_FACULTY','Faculty List');
define('TI_SUB_HEADING2_FACULTY','Add Faculty');
define('TI_SUB_HEADING3_FACULTY','Edit Faculty');
define('TI_TABLE_HEADING_FACULTY_NAME','Faculty Name');
define('TI_TABLE_HEADING_FACULTY_EMAIL','Faculty Email');
define('TI_TABLE_HEADING_FACULTY_SUBJECT_NAME','Assign Subject');
define('TI_FACULTY_LABEL_FACULTY_NAME','Faculty Name');
define('TI_FACULTY_LABEL_PHONE','Faculty Phone');
define('TI_FACULTY_LABEL_ADDRESS','Faculty Address');
define('TI_FACULTY_LABEL_FACULTY_EMAIL','Faculty Email');
define('TI_FACULTY_LABEL_PASSWORD','Faculty Password');
define('TI_FACULTY_LABEL_SUBJECT_NAME','Assign Subject');
define('TI_BUTTON_FACULTY_FACULTY_ADD','Add Faculty');
define('TI_PLACEHOLDER_FACULTY_FACULTY_NAME','Faculty Name');
define('TI_PLACEHOLDER_FACULTY_PHONE','Faculty Phone');
define('TI_PLACEHOLDER_FACULTY_ADDRESS','Faculty Address');
define('TI_PLACEHOLDER_FACULTY_FACULTY_EMAIL','Faculty Email');
define('TI_PLACEHOLDER_FACULTY_PASSWORD','Faculty Password');
define('TI_PLACEHOLDER_FACULTY_SUBJECT_NAME','Assign Subject');
define('TI_MESSAGE_FACULTY_ERROR_ALLREADY_EXITS','Faculty Already Exits');
define('TI_MESSAGE_FACULTY_ADD_SUCCESS','Faculty Added Successfully.');
define('TI_MESSAGE_FACULTY_ADD_ERROR',' Error Adding Faculty '. mysqli_error($con).'.');
define('TI_MESSAGE_POPUP_FACULTY_DELETE','Are you sure, you want to delete this faculty?');
define('TI_BUTTON_FACULTY_FACULTY_EDIT','Edit Faculty');
define('TI_MESSAGE_FACULTY_EDIT_SUCCESS','Faculty edited successfully.');
define('TI_MESSAGE_FACULTY_EDIT_MYSQL_ERROR','Error editing faculty  '. mysqli_error($con).'.');


//------Type of Question-------
define('TI_TYPE_OF_QUESTION_FILL_IN_THE_BLANKS','Fill In The Blanks');
define('TI_TYPE_OF_QUESTION_MATCH_THE_FOLLOWING','Match The Following');
define('TI_TYPE_OF_QUESTION_MULTI_ANSWER','Multi Answer');
define('TI_TYPE_OF_QUESTION_PARAGRAPH','Paragraph');
define('TI_TYPE_OF_QUESTION_SINGLE_ANSWER','Single Answer');
define('TI_TYPE_OF_QUESTION_VIDEO','Video');
define('TI_TYPE_OF_QUESTION_ADD_QUESTION','Please select');
define('TI_TYPE_OF_QUESTION_AUDIO','Audio');


//------Question Difficulty Lavel-------
define('TI_QUESTION_DIFFICULTY_LAVEL_EASY','Easy');
define('TI_QUESTION_DIFFICULTY_LAVEL_MEDIUM','Medium');
define('TI_QUESTION_DIFFICULTY_LAVEL_HARD','Hard');
define('TI_QUESTION_DIFFICULTY_LAVEL_EASY_QUESTION','Easy Question');
define('TI_QUESTION_DIFFICULTY_LAVEL_MEDIUM_QUESTION','Medium Question');
define('TI_QUESTION_DIFFICULTY_LAVEL_HARD_QUESTION','Hard Question');
define('TI_QUESTION_LAVEL_TOTAL_QUESTIOIN','Total Question');
define('TI_QUESTION_LAVEL_TOTAL_MARKS','Total Marks');

//------QUESTION TYPE PAGE------
define('TI_MAIN_HEADING_QUESTION_TYPE','Question Type');
define('TI_SUB_HEADING1_QUESTION_TYPE','Question Type List');
define('TI_TABLE_HEADING_QUESTION_TYPE_QUESTION_TYPE','Question Type');

//------INDEX PAGEE-------
define('TI_MAIN_HEADING_INDEX_LOGIN','Login');
define('TI_BUTTON_INDEX_FORGOT_PASSWORD','Forgot Password?');
define('TI_BUTTON_INDEX_LOGIN','Login');
//define('TI_BUTTON_INDEX_STUDENT_REGISTRATION','Student Registration');
define('TI_PLACEHOLDER_INDEX_EMAIL','Email');
define('TI_PLACEHOLDER_INDEX_PASSWORD','Password');
define('TI_MAIN_HEADING_INDEX_RESET_PASSWORD_LOGIN','Forgot Password');
define('TI_BUTTON_INDEX_SEND_MAIL','Send Mail');
define('TI_MESSAGE_INDEX_FORGOT_PASSWORD_ERROR','Please Enter a Valid Email');
//define('TI_INDEX_MAIL_FORGET_SUBJECT','Your password from');
define('TI_INDEX_FORGET_MAIL_CONTACT','Contact');
define('TI_INDEX_FORGET_MAIL_BESTREGARDS','Best Regards,');
define('TI_INDEX_FORGET_MAIL_YOURPASSWORD','Your Password:');
define('TI_INDEX_FORGET_MAIL_YOUREMAIL','Your Email:');
define('TI_INDEX_FORGET_MAIL_HELLO','Hello ');
define('TI_MESSAGE_INDEX_MAIL_SENT_SUCCESSFULLY','Email Sent Successfully.');
define('TI_MESSAGE_INDEX_MAIL_SENT_ERROR','Please try again! Server is not given responce');
define('TI_MESSAGE_INDEX_MAIL_ERROR','This Emil Id does not exist in our database. Please try again?');
define('TI_MESSAGE_INDEX_LOGOUT_SUCCESSFULY','<b>Logged Out Successfuly!</b>');
define('TI_INDEX_MESSAGE_INFORMATION','<br/><strong>Howdy!</strong> Please, don&#39;t tell anyone your password');
define('TI_INDEX_MESSAGE_LOGIN_ERROR_EMAIL_PASSWORD_EMPTY_MESSAGE','Enter a valid Email and Password combination.'); 
define('TI_INDEX_MESSAGE_LOGIN_ERROR_EMAIL_EMPTY_MESSAGE','Please enter a valid email.');
define('TI_INDEX_MESSAGE_LOGIN_ERROR_PASSWORD_EMPTY_MESSAGE','Please enter a valid password.');
define('TI_INDEX_MESSAGE_LOGIN_ERROR','Username/password combination incorrect.<br />	Please make sure your caps lock key is off and try again.');
define('TI_LOGIN_HEADER_SELECT_SECTION','Select Section');
define('TI_INDEX_SHOW_PASSWORD','Show Password?');

//------COMMON-------
define('TI_TABLE_HEADING_STATUS','Status');
define('TI_TABLE_HEADING_OPTIONS','Options');
define('TI_BUTTON_DEACTIVATE','Deactivate');
define('TI_BUTTON_ACTIVATE','Activate');
define('TI_BUTTON_PROFILE','Profile');
define('TI_BUTTON_EDIT','Edit');
define('TI_BUTTON_DELETE','Delete');
define('TI_BUTTON_SET_LANGUAGE','Set Default');
define('TI_BUTTON_BACK','Back');
define('TI_BUTTON_LIST_OF_RESULT','List of Result');
define('TI_BUTTON_ADD_QUESTION','Add Question');
define('TI_BUTTON_VIEW_QUESTION','View Question');
define('TI_LOADING_DATA','Please wait data is loading'); 
define('TI_BUTTON_CLOSE','Close');
define('TI_HEADING_POPUP_CONFIRMATION', 'Confirmation!');
define('TI_BUTTON_CONFIRME', 'Confirm');
define('TI_BUTTON_CANCEL', 'Cancel');
define('TI_MESSAGE_STATUS_DATA_ACTIVE','Sure, you want to Activate?');
define('TI_MESSAGE_STATUS_DATA_DEACTIVE','Sure, you want to Dectivate?');
define('TI_POPUP_LOGIN_HEADER_STUDENT', 'Student');
define('TI_POPUP_LOGIN_HEADER_CENTER', 'Center');
define('TI_POPUP_LOGIN_HEADER_ADMIN','Admin');
//define('TI_BUTTON_NOTICE_CENTER','Notice to Center');
//define('TI_BUTTON_NOTICE_STUDENT','Notice to Student');
define('TI_COPY','&copy; '.gmdate('Y'));
define('TI_MESSAGE_POPUP_LANGUAGES_SET_DEFAULT','Are you sure, you want to Set this language as  default?');
//define('TI_MESSAGE_POPUP_CURRENCY_SET_DEFAULT','Are you sure, you want to Set this currency default ?');
define('TI_HEADER_DROPDOWN_HEADER_HOME','Home');
define('TI_HEADER_DROPDOWN_HEADER_STUDENT','Student');
define('TI_HEADER_DROPDOWN_HEADER_CENTER','Center');
define('TI_HEADER_DROPDOWN_HEADER_FACULTY','Faculty');
define('TI_HEADER_DROPDOWN_HEADER_ADMIN','Admin');

//define('TI_POPUP_TAKE_EXAM','You have already taken this exam.');
//define('TI_POPUP_TAKE_EXAM_AFTER_DAYS','You will be able to take up this exam after');
//define('TI_EXAM_ERROR_DAY',' day/s.');


//------LANGUAGES PAGE-------
define('TI_MAIN_HEADING_LANGUAGES','Manage Language');
define('TI_SUB_HEADING1_LANGUAGES','Languages List');
//define('TI_SUB_HEADING2_LANGUAGES','Add Language');
//define('TI_SUB_HEADING3_LANGUAGES','Edit Language');
//define('TI_LABEL_LANGUAGES_NAME','Language Name');
//define('TI_PLACEHOLDER_LANGUAGES_NAME','Language Name');
//define('TI_LABEL_LANGUAGES_CODE','Language Code');
//define('TI_PLACEHOLDER_LANGUAGES_CODE','Language Code');
//define('TI_LABEL_LANGUAGES_IMAGE','Language Image');
//define('TI_PLACEHOLDER_LANGUAGES_IMAGE','Language Image');
//define('TI_LABEL_LANGUAGES_DIRECTORY','Language directory');
//define('TI_PLACEHOLDER_LANGUAGES_DIRECTORY','Language directory');
//define('TI_LABEL_LANGUAGES_SORT_ORDERY','Language Sort Ordery');
//define('TI_PLACEHOLDER_LANGUAGES_SORT_ORDERY','Language Sort Ordery');
//define('TI_LABEL_LANGUAGES_SET_AS_DEFAULT','Language Set As Default');
//define('TI_PLACEHOLDER_LANGUAGES_SET_AS_DEFAULT','Language Set As Default');
//define('TI_BUTTON_LANGUAGES_ADD_LANGUAGES','Add Languages');
//define('TI_BUTTON_LANGUAGES_EDIT_LANGUAGES','Edit Languages');
//define('TI_MESSAGE_LANGUAGES_SUCCESSFULLY','Language addid successfully.');
//define('TI_MESSAGE_LANGUAGES_ERROR',' Error Language addid '. mysqli_error($con).'.');
define('TI_TABLE_HEADING_LANGUAGES_NAME','Language Name');
define('TI_TABLE_HEADING_LANGUAGES_CODE','Language Code');
define('TI_TABLE_HEADING_LANGUAGES_SET_AS_DEFAULT','Set As Default');
define('TI_TABLE_HEADING_LANGUAGES_ANS_SET_AS_DEFAULT','Default');
//define('TI_MESSAGE_LANGUAGES_EDIT_SUCCESSFULLY','Language edited successfully.');
//define('TI_MESSAGE_LANGUAGES_EDIT_ERROR',' Error Language edited '. mysqli_error($con).'.');
//define('TI_MESSAGE_POPUP_LANGUAGES_DELETE','Are you sure, you want to delete this languages ?');


//------SUBJECT PAGE------
define('TI_MAIN_HEADING_SUBJECT','Manage Subject');
define('TI_SUB_HEADING1_SUBJECT','Subject List');
//define('TI_SUB_HEADING2_SUBJECT','Add Subject');
//define('TI_SUB_HEADING3_SUBJECT','Edit Subject');
define('TI_TABLE_HEADING_SUBJECT_SUBJECT_NAME','Subject Name');
define('TI_TABLE_HEADING_SUBJECT_NUMBER','Sr. No.');


//define('TI_LABEL_SUBJECT_SUBJECT_NAME','Subject Name');
//define('TI_BUTTON_SUBJECT_ADD_SUBJECT','Add Subject');
//define('TI_BUTTON_SUBJECT_EDIT_SUBJECT','Edit Subject');
//define('TI_MESSAGE_SUBJECT_ERROR_ALLREADY_EXITS','Allready Exits');
//define('TI_MESSAGE_SUBJECT_SUCCESSFULLY','Subject successfully added.');
//define('TI_MESSAGE_SUBJECT_ERROR',' Error subject adding '. mysqli_error($con).'.');
//define('TI_MESSAGE_POPUP_SUBJECT_DELETE','Are you sure, you want to delete this subject ?');
//define('TI_MESSAGE_SUBJECT_SUCCESSFULLY_EDIT','subject successfully edited.');
//define('TI_PLACEHOLDER_SUBJECT_SUBJECTNAME','Subject Name');

//------exam evaluate PAGE------
define('TI_MAIN_HEADING_EXAM_EVALUATE','Manage Evaluate Exam');
define('TI_MAIN_HEADING_SUB_1_EXAM_EVALUATE','Exam List');
define('TI_TABLE_HEADING_EXAM_EVALUATE_EXAM_NAME','Exam Name');
define('TI_BUTTON_EXAM_EVALUATE_STUDENT_LIST','Student List');

define('TI_MAIN_HEADING_STUDENT_EXAM_EVALUATE_LIST','Manage Student');
define('TI_MAIN_HEADING_SUB_1_STUDENT_EXAM_EVALUATE_LIST','Student List For ');
define('TI_TABLE_HEADING_STUDENT_EXAM_EVALUATE_LIST_STUDENT_NAME','Student Name');
define('TI_TABLE_HEADING_STUDENT_EXAM_EVALUATE_LIST_EXAM_NAME','Exam Name');
define('TI_TABLE_HEADING_STUDENT_EXAM_EVALUATE_LIST_DATE','Date');
define('TI_TABLE_HEADING_STUDENT_EXAM_EVALUATE_LIST_CATEGORY_NAME','Category Name');
define('TI_TABLE_HEADING_STUDENT_EXAM_EVALUATE_LIST_SUBCATEGORY_NAME','Subcategory Name');
define('TI_TABLE_HEADING_STUDENT_EXAM_EVALUATE_LIST_SUBJECT_NAME','Subject Name');
define('TI_BUTTON_CHECKED_EXAM','Checked');
define('TI_BUTTON_CHECK_EXAM','Check');

define('TI_MAIN_HEADING_MARKS_EXAM_EVALUATE','Manage Exam Marks');
define('TI_MAIN_HEADING_SUB_1_MARKS_EXAM_EVALUATE','Exam Marks');
define('TI_LABEL_MARKS_EXAM_EVALUATE_QUESTION','Question');
define('TI_LABEL_MARKS_EXAM_EVALUATE_CORRECT_ANSWER','Correct Answer');
define('TI_LABEL_MARKS_EXAM_EVALUATE_STUDENT_ANSWER','Student Answer');
define('TI_LABEL_MARKS_EXAM_EVALUATE_MAX_MARKS','Max Marks');
define('TI_MESSAGE_MARKS_EXAM_EVALUATE_NOT_ATTEMPTED','Not Attempted');
define('TI_LABEL_MARKS_EXAM_EVALUATE_MARKS','Marks Obtd.');


//------CHANGEPASSWORD PAGE------
define('TI_MAIN_HEADING_CHANGEPASSWORD','Manage Change Password');
define('TI_SUB_HEADING1_CHANGEPASSWORD','Change Password');
define('TI_LABEL_CHANGEPASSWORD_CURRENT_PASSWORD',' Current Password');
define('TI_LABEL_CHANGEPASSWORD_NEW_PASSWORD',' New Password');
define('TI_LABEL_CHANGEPASSWORD_CONFIRM_PASSWORD',' Confirm New Password');
define('TI_BUTTON_CHANGEPASSWORD_UPDATE_PASSWORD','Update Password');
define('TI_MESSAGE_CHANGEPASSWORD_ERROR_CURRENT_PASSWORD_EMPTY','Current Password is empty');
define('TI_MESSAGE_CHANGEPASSWORD_ERROR_NEW_PASSWORD_EMPTY','New Password is empty');
define('TI_MESSAGE_CHANGEPASSWORD_ERROR_CONFIRM_PASSWORD_EMPTY','Confirm password is empty');
define('TI_MESSAGE_CHANGEPASSWORD_ERROR_PASSWORD_MATCH','Password Confirmation failed. New Password and Confirm Password must be same');
define('TI_MESSAGE_CHANGEPASSWORD_SUCCESSFULLY','Success! Your Password has been changed!');
define('TI_MESSAGE_CHANGEPASSWORD_ERROR','Password change failed');
define('TI_MESSAGE_CHANGEPASSWORD_CURRENT_PASSWORD_WRONG','Current Password is wrong');
define('TI_MESSAGE_OLD_PASSWORD_WRONG','Password does not match! Please retry.');

define('TI_PLACEHOLDER_CHANGEPASSWORD_CURRENT_PASSWORD','Current Password');
define('TI_PLACEHOLDER_CHANGEPASSWORD_NEW_PASSWORD','New Password');
define('TI_PLACEHOLDER_CHANGEPASSWORD_CONFIRM_NEW_PASSWORD','Confirm New Password');

//------HOME PAGE------
define('TI_MANAGE_HEADING_HOME','Faculty Dashboard');


//------DASHBOARD PAGE------

define('TI_DESBOARD_ICON_DASHBOARD','Dashboard');//1--show all
define('TI_DESBOARD_ICON_SUBJECT', 'Subject');//2
define('TI_DESBOARD_ICON_EXAM_EVALUATE', 'Exam Evaluate');//3
define('TI_DESBOARD_ICON_CONTACTUS', 'Contact Us');//11
define('TI_DESBOARD_ICON_LANGUAGES','Languages');//9


// ------LEFT MENU PAGE------
define('TI_LEFT_MENU_DASHBOARD','Dashboard');//1--show all
define('TI_LEFT_MENU_SUBJECT', 'Subject');//6
define('TI_LEFT_MENU_EXAM_EVALUATE', 'Evaluate Exam');//6
define('TI_LEFT_MENU_CONTACTUS', 'Contact Us');//11
define('TI_LEFT_MENU_SETTINGS','Settings');//extra 
define('TI_LEFT_MENU_LANGUAGES','Languages');//12



//------MATATAG PAGE------
define('TI_MANAGE_MATATAG_TITLE','eEdumaster - Online Examination by TestQuest eLearning: ');

//------MAIN HEADER PAGE--------
define('TI_MAIN_HEADER_ACCOUNT','Account');
define('TI_MAIN_HEADER_FACULTY_PANEL','Faculty Panel');
define('TI_MAIN_HEADER_PROFILE','Profile');
define('TI_MAIN_HEADER_LOGOUT','Logout');
define('TI_MAIN_HEADER_CHANGE_PASSWORD','Change Password');


//------CONTACT Us PAGE------
define('TI_MAIN_HEADING_CONTACT','Contact Us');
define('TI_SUB_HEADING1_CONTACT','Contact Center');
define('TI_SUB_HEADING2_CONTACT','Contact Admin');
define('TI_LABEL_CONTACT_ADMIN','Admin');
define('TI_LABEL_CONTACT_SUBJECT','Subject');
define('TI_PLACEHOLDER_CONTACT_SUBJECT','Subject');
define('TI_LABEL_CONTACT_MESSAGE','Message');
define('TI_PLACEHOLDER_CONTACT_MESSAGE','Message');
define('TI_BUTTON_CONTACT_SEND_MAIL','Send Mail');
define('TI_DROPDOWN_CONTACT_ADMIN_NAME','Please Select Admin');
define('TI_TABLE_HEADING_CONTACT_USER_NAME','User Name');
define('TI_TABLE_HEADING_CONTACT_CATEGORY_EMAIL','User Email');
define('TI_TABLE_HEADING_CONTACT_CATEGORY_NAME','Category Name');
define('TI_ALERT_MESSAGE_CONTACT_ADMIN','Please select at least one User email /User name to send the mail');
define('TI_TABLE_HEADING_CONTACT_NAME','Contact Name');

//------Contactus page------
define('TI_STUDENT_MAIL_MESSAGE','Mail Send Successfully');
define('TI_STUDENT_MAIL_MESSAGE_ERROR','Mail is not send '. mysqli_error($con).'.');
define('TI_STUDENT_SUB_HEADING1_MAIL','Mail');
define('TI_STUDENT_SUB_HEADING2_MAIL','Contact Info');
define('TI_CONTACT_ERROR_INFO','Select atleast one admin');
define('TI_NAME','Name');
define('TI_STUDENT_MAIL_INFO_CENTER_NAME','Center Name');
define('TI_STUDENT_MAIL_INFO_ADDRESS','Address');
define('TI_STUDENT_MAIL_INFO_STATE_ZONE','State/Zone');
define('TI_STUDENT_MAIL_INFO_COUNTRY','Country');
define('TI_STUDENT_MAIL_INFO_PHONE_NO','Phone No.');
define('TI_STUDENT_MAIL_INFO_EMAIL','E-Mail');
define('TI_CONTENT_AREA_HEADING1','New Notice');
define('TI_CONTENT_AREA_HEADING2','Buy Package');
define('TI_CONTENT_AREA_HEADING3','No. of attempts for exam');
define('TI_CONTENT_AREA_HEADING4','Marks scored in exam');
define('TI_BUTTON_MARKS_EDIT','Submit');
define('TI_LABEL_MARKS_EXAM_EVALUATE_REMARK','Remark');
define('TI_PLACEHOLDER_MARKS_EXAM_EVALUATE_REMARK','Write your Remark');
define('TI_MAIN_HEADING_FORGOT_PASSWORD','Forgot Password');

define('TI_MAIN_FORGOT_PASSWORD_SIGN_LINK','Signin');
define('TI_MAIN_FORGOT_PASSWORD_RESET_BUTTON','Send Password Reset Link');
define('TI_MAIN_FORGOT_PASSWORD_SUBMIT_BUTTON','Submit');
?>