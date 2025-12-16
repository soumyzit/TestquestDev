<?php
#########################
#						#
#  Hindi Language		#
#						#
#########################



define('TI_MAIN_HEADING_FACULTY','अध्यापक का  प्रबंधन');
//define('TI_SUB_HEADING1_FACULTY','Faculty List');
//define('TI_SUB_HEADING2_FACULTY','Add Faculty');
define('TI_SUB_HEADING3_FACULTY','अध्यापक संपादित करें');
define('TI_TABLE_HEADING_FACULTY_NAME','अध्यापक का नाम');
define('TI_TABLE_HEADING_FACULTY_EMAIL','अध्यापक का  ईमेल');
define('TI_TABLE_HEADING_FACULTY_SUBJECT_NAME','विषय सौंपें');
define('TI_FACULTY_LABEL_FACULTY_NAME','अध्यापक का नाम');
define('TI_FACULTY_LABEL_PHONE','अध्यापक का  फोन');
define('TI_FACULTY_LABEL_ADDRESS','अध्यापक का पता');
define('TI_FACULTY_LABEL_FACULTY_EMAIL','अध्यापक का  ईमेल');
define('TI_FACULTY_LABEL_PASSWORD','अध्यापक का पासवर्ड');
define('TI_FACULTY_LABEL_SUBJECT_NAME','विषय सौंपें');
define('TI_BUTTON_FACULTY_FACULTY_ADD','अध्यापक का जोड़ें');
define('TI_PLACEHOLDER_FACULTY_FACULTY_NAME','अध्यापक का नाम');
define('TI_PLACEHOLDER_FACULTY_PHONE','अध्यापक का  फोन');
define('TI_PLACEHOLDER_FACULTY_ADDRESS','अध्यापक का पता');
define('TI_PLACEHOLDER_FACULTY_FACULTY_EMAIL','अध्यापक का  ईमेल');
define('TI_PLACEHOLDER_FACULTY_PASSWORD','अध्यापक का पासवर्ड');
define('TI_PLACEHOLDER_FACULTY_SUBJECT_NAME','विषय सौंपें');
define('TI_MESSAGE_FACULTY_ERROR_ALLREADY_EXITS','अध्यापक पहले से जोड़ें जा चुके हैं');
define('TI_MESSAGE_FACULTY_ADD_SUCCESS','अध्यापक सफलतापूर्वक जोड़ा गया');
define('TI_MESSAGE_FACULTY_ADD_ERROR',' त्रुटि अध्यापक संपादित  '. mysqli_error($con).'.');
define('TI_MESSAGE_POPUP_FACULTY_DELETE','क्या आप वाकई इस अध्यापक  को हटाना चाहते हैं? ?');
define('TI_BUTTON_FACULTY_FACULTY_EDIT','अध्यापक संपादित करें');
define('TI_MESSAGE_FACULTY_EDIT_SUCCESS','अध्यापक को सफलतापूर्वक संपादित किया गया');
define('TI_MESSAGE_FACULTY_EDIT_MYSQL_ERROR','त्रुटि अध्यापक संपादित '. mysqli_error($con).'.');




//------Type of Question-------
define('TI_TYPE_OF_QUESTION_FILL_IN_THE_BLANKS','खली जगह भरें');
define('TI_TYPE_OF_QUESTION_MATCH_THE_FOLLOWING','निम्नलिखित को मिलाएं');
define('TI_TYPE_OF_QUESTION_MULTI_ANSWER','बहु उत्तर');
define('TI_TYPE_OF_QUESTION_PARAGRAPH','अनुच्छेद');
define('TI_TYPE_OF_QUESTION_SINGLE_ANSWER','एकल उत्तर');
define('TI_TYPE_OF_QUESTION_VIDEO','वीडियो');
define('TI_TYPE_OF_QUESTION_ADD_QUESTION','कृपया चुने');
define('TI_TYPE_OF_QUESTION_AUDIO','ऑडियो');

//------Question Difficulty Lavel-------
define('TI_QUESTION_DIFFICULTY_LAVEL_EASY','आसान');
define('TI_QUESTION_DIFFICULTY_LAVEL_MEDIUM','मध्यम');
define('TI_QUESTION_DIFFICULTY_LAVEL_HARD','कठिन');
define('TI_QUESTION_DIFFICULTY_LAVEL_EASY_QUESTION','आसान सवाल');
define('TI_QUESTION_DIFFICULTY_LAVEL_MEDIUM_QUESTION','मध्यम प्रश्न');
define('TI_QUESTION_DIFFICULTY_LAVEL_HARD_QUESTION','मुश्किल सवाल');
define('TI_QUESTION_LAVEL_TOTAL_QUESTIOIN','कुल प्रश्न');
define('TI_QUESTION_LAVEL_TOTAL_MARKS','कुल मार्क');

//------QUESTION TYPE PAGE------

define('TI_MAIN_HEADING_QUESTION_TYPE','प्रश्न प्रकार');
define('TI_SUB_HEADING1_QUESTION_TYPE','प्रश्न प्रकार सूची');
define('TI_TABLE_HEADING_QUESTION_TYPE_QUESTION_TYPE','प्रश्न प्रकार');



//------INDEX PAGEE-------
define('TI_MAIN_HEADING_INDEX_LOGIN','लॉग इन करें');
define('TI_BUTTON_INDEX_FORGOT_PASSWORD','पासवर्ड भूल गए?');
define('TI_BUTTON_INDEX_LOGIN','लॉग इन करें');
define('TI_BUTTON_INDEX_STUDENT_REGISTRATION','छात्र पंजीकरण');
define('TI_PLACEHOLDER_INDEX_EMAIL','ईमेल');
define('TI_PLACEHOLDER_INDEX_PASSWORD','पासवर्ड');
define('TI_MAIN_HEADING_INDEX_RESET_PASSWORD_LOGIN','पासवर्ड भूल गए');
define('TI_BUTTON_INDEX_SEND_MAIL','मेल भेजे');
define('TI_MESSAGE_INDEX_FORGOT_PASSWORD_ERROR','कृपया मान्य ईमेल को दर्ज करें');
define('TI_INDEX_MAIL_FORGET_SUBJECT','से आपका पासवर्ड');
define('TI_INDEX_FORGET_MAIL_CONTACT','संपर्क करें');
define('TI_INDEX_FORGET_MAIL_BESTREGARDS','सादर,');
define('TI_INDEX_FORGET_MAIL_YOURPASSWORD','आपका पासवर्ड:');
define('TI_INDEX_FORGET_MAIL_YOUREMAIL','तुम्हारा ईमेल:');
define('TI_INDEX_FORGET_MAIL_HELLO','नमस्ते ');
define('TI_MESSAGE_INDEX_MAIL_SENT_SUCCESSFULLY','सफलतापूर्वक भेजा गया ईमेल.');
define('TI_MESSAGE_INDEX_MAIL_SENT_ERROR','कृपया पुन: प्रयास करें! सर्वर को प्रतिक्रिया नहीं दी गई है');
define('TI_MESSAGE_INDEX_MAIL_ERROR','यह एमिल आईडी हमारे डेटाबेस में मौजूद नहीं है कृपया पुन: प्रयास करें?');
define('TI_MESSAGE_INDEX_LOGOUT_SUCCESSFULY','<b>सफलतापूर्वक लॉगआउट करें!</b>');
define('TI_INDEX_MESSAGE_INFORMATION','<br/><strong> हाउडी! </ strong> कृपया, किसी को अपना पासवर्ड नहीं बताएं');
define('TI_INDEX_MESSAGE_LOGIN_ERROR_EMAIL_PASSWORD_EMPTY_MESSAGE','एक वैध ईमेल और पासवर्ड संयोजन दर्ज करें'); 
define('TI_INDEX_MESSAGE_LOGIN_ERROR_EMAIL_EMPTY_MESSAGE','कृपया मान्य ईमेल को दर्ज करें.');
define('TI_INDEX_MESSAGE_LOGIN_ERROR_PASSWORD_EMPTY_MESSAGE','कृपया मान्य पासवर्ड दर्ज करें');
define('TI_INDEX_MESSAGE_LOGIN_ERROR','उपयोगकर्ता नाम / पासवर्ड संयोजन गलत है। <br /> कृपया सुनिश्चित करें कि आपकी कैप्स लॉक कुंजी बंद है और पुनः प्रयास करें।');
define('TI_LOGIN_HEADER_SELECT_SECTION','अनुभाग का चयन करें');
define('TI_INDEX_SHOW_PASSWORD','शो पासवर्ड?');


//------COMMON-------
define('TI_TABLE_HEADING_STATUS','स्थिति');
define('TI_TABLE_HEADING_OPTIONS','विकल्प');
define('TI_BUTTON_DEACTIVATE','निष्क्रिय ');
define('TI_BUTTON_ACTIVATE','सक्रिय');
define('TI_BUTTON_PROFILE','प्रोफाइल');
define('TI_BUTTON_EDIT','संपादित करें');
define('TI_BUTTON_DELETE','हटाना');
define('TI_BUTTON_SET_LANGUAGE','डिफॉल्ट सेट करें');
define('TI_BUTTON_BACK','वापस');
define('TI_BUTTON_LIST_OF_RESULT','परिणाम की सूची');
define('TI_BUTTON_ADD_QUESTION','प्रश्न जोड़ें');
define('TI_BUTTON_VIEW_QUESTION','प्रश्न देखें');
define('TI_LOADING_DATA','कृपया प्रतीक्षा करें डेटा लोड हो रहा है'); 
define('TI_BUTTON_CLOSE','बंद करे');
define('TI_HEADING_POPUP_CONFIRMATION', 'पुष्टिकरण!');
define('TI_BUTTON_CONFIRME', 'पुष्टि करें');
define('TI_BUTTON_CANCEL', 'रद्द करना');
define('TI_MESSAGE_STATUS_DATA_ACTIVE','ज़रूर, आप सक्रिय करना चाहते हैं?');
define('TI_MESSAGE_STATUS_DATA_DEACTIVE','ज़रूर, आप निष्क्रिय करना चाहते हैं ?');
define('TI_POPUP_LOGIN_HEADER_STUDENT', 'छात्र');
define('TI_POPUP_LOGIN_HEADER_CENTER', 'केंद्र');
define('TI_POPUP_LOGIN_HEADER_ADMIN','व्यवस्थापक');
define('TI_BUTTON_NOTICE_CENTER','केंद्र को नोटिस');
define('TI_BUTTON_NOTICE_STUDENT','छात्र को सूचना');
define('TI_COPY','&copy; '.gmdate('Y'));
define('TI_MESSAGE_POPUP_LANGUAGES_SET_DEFAULT','क्या आप निश्चित हैं, आप इस भाषा को डिफ़ॉल्ट सेट करना चाहते हैं?');
define('TI_MESSAGE_POPUP_CURRENCY_SET_DEFAULT','क्या आप वाकई इस मुद्रा को डिफ़ॉल्ट सेट करना चाहते हैं?');
define('TI_HEADER_DROPDOWN_HEADER_HOME','घर');
define('TI_HEADER_DROPDOWN_HEADER_STUDENT','छात्र');
define('TI_HEADER_DROPDOWN_HEADER_CENTER','केंद्र');
define('TI_HEADER_DROPDOWN_HEADER_ADMIN','व्यवस्थापक');
define('TI_HEADER_DROPDOWN_HEADER_FACULTY','अध्यापक');


//------LANGUAGES PAGE-------
define('TI_MAIN_HEADING_LANGUAGES','भाषा');
define('TI_SUB_HEADING1_LANGUAGES','भाषा सूची');
define('TI_SUB_HEADING2_LANGUAGES','भाषा जोड़ें');
define('TI_SUB_HEADING3_LANGUAGES','भाषा संपादित करें');
define('TI_LABEL_LANGUAGES_NAME','भाषा का नाम');
define('TI_PLACEHOLDER_LANGUAGES_NAME','भाषा का नाम');
define('TI_LABEL_LANGUAGES_CODE','भाषा कोड');
define('TI_PLACEHOLDER_LANGUAGES_CODE','भाषा कोड');
define('TI_LABEL_LANGUAGES_IMAGE','भाषा की छवि');
define('TI_PLACEHOLDER_LANGUAGES_IMAGE','भाषा की छवि');
define('TI_LABEL_LANGUAGES_DIRECTORY','भाषा निर्देशिका');
define('TI_PLACEHOLDER_LANGUAGES_DIRECTORY','भाषा निर्देशिका');
define('TI_LABEL_LANGUAGES_SORT_ORDERY','भाषा क्रम ');
define('TI_PLACEHOLDER_LANGUAGES_SORT_ORDERY','भाषा क्रम ');
define('TI_LABEL_LANGUAGES_SET_AS_DEFAULT','भाषा सेट डिफ़ॉल्ट रूप में');
define('TI_PLACEHOLDER_LANGUAGES_SET_AS_DEFAULT','भाषा सेट डिफ़ॉल्ट रूप में');
define('TI_BUTTON_LANGUAGES_ADD_LANGUAGES','भाषा जोड़ें');
define('TI_BUTTON_LANGUAGES_EDIT_LANGUAGES','भाषा संपादित करें');
define('TI_MESSAGE_LANGUAGES_SUCCESSFULLY','भाषा को सफलतापूर्वक जोड़ा गया.');
define('TI_MESSAGE_LANGUAGES_ERROR',' त्रुटि भाषा जोड़ा '. mysqli_error($con).'.');
define('TI_TABLE_HEADING_LANGUAGES_NAME','भाषा का नाम');
define('TI_TABLE_HEADING_LANGUAGES_CODE','भाषा कोड');
define('TI_TABLE_HEADING_LANGUAGES_SET_AS_DEFAULT','डिफाल्ट के रूप में सेट');
define('TI_TABLE_HEADING_LANGUAGES_ANS_SET_AS_DEFAULT','डिफ़ॉल्ट');
define('TI_MESSAGE_LANGUAGES_EDIT_SUCCESSFULLY','भाषा सफलतापूर्वक संपादित की गई');
define('TI_MESSAGE_LANGUAGES_EDIT_ERROR',' त्रुटि भाषा संपादित '. mysqli_error($con).'.');
define('TI_MESSAGE_POPUP_LANGUAGES_DELETE','क्या आप वाकई इस भाषा को हटाना चाहते हैं?');


//------SUBJECT PAGE------
define('TI_MAIN_HEADING_SUBJECT','विषय प्रबंधित करें');
define('TI_SUB_HEADING1_SUBJECT','विषय सूची');
define('TI_SUB_HEADING2_SUBJECT','विषय जोड़ें');
define('TI_SUB_HEADING3_SUBJECT','विषय संपादित करें');
define('TI_TABLE_HEADING_SUBJECT_SUBJECT_NAME','विषय नाम');
define('TI_TABLE_HEADING_SUBJECT_NUMBER','क्रमांक');
define('TI_LABEL_SUBJECT_SUBJECT_NAME','विषय नाम');
define('TI_BUTTON_SUBJECT_ADD_SUBJECT','विषय जोड़ें');
define('TI_BUTTON_SUBJECT_EDIT_SUBJECT','विषय संपादित करें');
define('TI_MESSAGE_SUBJECT_ERROR_ALLREADY_EXITS','पहले से ही मौजूद है');
define('TI_MESSAGE_SUBJECT_SUCCESSFULLY','विषय सफलतापूर्वक जोड़ा गया।');
define('TI_MESSAGE_SUBJECT_ERROR',' त्रुटि विषय जोड़ना '. mysqli_error($con).'.');
define('TI_MESSAGE_POPUP_SUBJECT_DELETE','क्या आप वाकई इस विषय को हटाना चाहते हैं?');
define('TI_MESSAGE_SUBJECT_SUCCESSFULLY_EDIT','विषय सफलतापूर्वक संपादित');
define('TI_PLACEHOLDER_SUBJECT_SUBJECTNAME','विषय नाम');





//------exam evaluate PAGE------
define('TI_MAIN_HEADING_EXAM_EVALUATE','परीक्षा के मूल्यांकन का प्रबंधन करें');
define('TI_MAIN_HEADING_SUB_1_EXAM_EVALUATE','परीक्षा सूची');
define('TI_TABLE_HEADING_EXAM_EVALUATE_EXAM_NAME','परीक्षा का नाम');
define('TI_BUTTON_EXAM_EVALUATE_STUDENT_LIST','छात्र सूची');
define('TI_MAIN_HEADING_STUDENT_EXAM_EVALUATE_LIST','छात्र सूची का प्रबंधन करें');
define('TI_MAIN_HEADING_SUB_1_STUDENT_EXAM_EVALUATE_LIST','छात्र सूची के लिए ');
define('TI_TABLE_HEADING_STUDENT_EXAM_EVALUATE_LIST_STUDENT_NAME','छात्र का नाम');
define('TI_TABLE_HEADING_STUDENT_EXAM_EVALUATE_LIST_EXAM_NAME','परीक्षा का नाम');
define('TI_TABLE_HEADING_STUDENT_EXAM_EVALUATE_LIST_DATE','दिनांक');
define('TI_TABLE_HEADING_STUDENT_EXAM_EVALUATE_LIST_CATEGORY_NAME','श्रेणी नाम');
define('TI_TABLE_HEADING_STUDENT_EXAM_EVALUATE_LIST_SUBCATEGORY_NAME','उपश्रेणी नाम');
define('TI_TABLE_HEADING_STUDENT_EXAM_EVALUATE_LIST_SUBJECT_NAME','विषय नाम');
define('TI_MAIN_HEADING_MARKS_EXAM_EVALUATE','परीक्षा के अंक प्रबंधित करें');
define('TI_MAIN_HEADING_SUB_1_MARKS_EXAM_EVALUATE','परीक्षा के अंक');
define('TI_LABEL_MARKS_EXAM_EVALUATE_QUESTION','प्रश्न');
define('TI_LABEL_MARKS_EXAM_EVALUATE_CORRECT_ANSWER','सही उत्तर');
define('TI_LABEL_MARKS_EXAM_EVALUATE_STUDENT_ANSWER','छात्र का उत्तर');
define('TI_LABEL_MARKS_EXAM_EVALUATE_MAX_MARKS','अधिकतम अंक');
define('TI_MESSAGE_MARKS_EXAM_EVALUATE_NOT_ATTEMPTED','प्रयास नहीं किया');
define('TI_LABEL_MARKS_EXAM_EVALUATE_MARKS','अंक');




//------CHANGEPASSWORD PAGE------
define('TI_MAIN_HEADING_CHANGEPASSWORD','पासवर्ड बदलें प्रबंधित करें');
define('TI_SUB_HEADING1_CHANGEPASSWORD','पासवर्ड बदलें');
define('TI_LABEL_CHANGEPASSWORD_CURRENT_PASSWORD',' वर्तमान पासवर्ड');
define('TI_LABEL_CHANGEPASSWORD_NEW_PASSWORD',' नया पासवर्ड');
define('TI_LABEL_CHANGEPASSWORD_CONFIRM_PASSWORD',' नए पासवर्ड की पुष्टि करें');
define('TI_BUTTON_CHANGEPASSWORD_UPDATE_PASSWORD','पासवर्ड अपडेट करें');
define('TI_MESSAGE_CHANGEPASSWORD_ERROR_CURRENT_PASSWORD_EMPTY','वर्तमान पासवर्ड खाली है');
define('TI_MESSAGE_CHANGEPASSWORD_ERROR_NEW_PASSWORD_EMPTY','नया पासवर्ड खाली है');
define('TI_MESSAGE_CHANGEPASSWORD_ERROR_CONFIRM_PASSWORD_EMPTY','पासवर्ड की पुष्टि करें रिक्त है');
define('TI_MESSAGE_CHANGEPASSWORD_ERROR_PASSWORD_MATCH','पासवर्ड पुष्टिकरण विफल हुआ नया पासवर्ड और पासवर्ड की पुष्टि करें समान होना चाहिए');
define('TI_MESSAGE_CHANGEPASSWORD_SUCCESSFULLY','सफलता! आपका पासवर्ड बदल दिया गया है!');
define('TI_MESSAGE_CHANGEPASSWORD_ERROR','पासवर्ड परिवर्तन विफल रहा');
define('TI_MESSAGE_CHANGEPASSWORD_CURRENT_PASSWORD_WRONG','वर्तमान पासवर्ड गलत है');
define('TI_PLACEHOLDER_CHANGEPASSWORD_CURRENT_PASSWORD','वर्तमान पासवर्ड');
define('TI_PLACEHOLDER_CHANGEPASSWORD_NEW_PASSWORD','नया पासवर्ड');
define('TI_PLACEHOLDER_CHANGEPASSWORD_CONFIRM_NEW_PASSWORD','नए पासवर्ड की पुष्टि करें');
define('TI_MESSAGE_OLD_PASSWORD_WRONG','पासवर्ड मैच नहीं कर रहा है! कृपया पुन: प्रयास करें.');






//------HOME PAGE------
define('TI_MANAGE_HEADING_HOME','शिक्षक डैशबोर्ड');


//------DESBOARD PAGE------

define('TI_DESBOARD_ICON_DASHBOARD','डैशबोर्ड');//1--show all
define('TI_DESBOARD_ICON_SUBJECT', 'विषय');//2
define('TI_DESBOARD_ICON_EXAM_EVALUATE', 'परीक्षा का मूल्यांकन');//3
define('TI_DESBOARD_ICON_CONTACTUS', 'हमसे संपर्क करें');//11
define('TI_DESBOARD_ICON_LANGUAGES','भाषा');//9

// ------LEFT MENU PAGE------
define('TI_LEFT_MENU_DASHBOARD','डैशबोर्ड');//1--show all
define('TI_LEFT_MENU_SUBJECT', 'विषय');//6
define('TI_LEFT_MENU_EXAM_EVALUATE', 'परीक्षा का मूल्यांकन');//6
define('TI_LEFT_MENU_CONTACTUS', 'हमसे संपर्क करें');//11
define('TI_LEFT_MENU_SETTINGS','सेटिंग्स');//extra 
define('TI_LEFT_MENU_LANGUAGES','भाषा');//12

//------MATATAG PAGE------
define('TI_MANAGE_MATATAG_TITLE','टीआई ऑनलाइन परीक्षा प्रणाली: ');

//------MAIN HEADER PAGE--------

define('TI_MAIN_HEADER_FACULTY_PANEL','शिक्षक पैनल');
define('TI_MAIN_HEADER_ACCOUNT','लेखा');
define('TI_MAIN_HEADER_PROFILE','प्रोफाइल');
define('TI_MAIN_HEADER_LOGOUT','लॉग आउट करे');
define('TI_MAIN_HEADER_CHANGE_PASSWORD','पासवर्ड बदलें');

//------CONTACT Us PAGE------
define('TI_MAIN_HEADING_CONTACT','हमसे संपर्क करें');
define('TI_SUB_HEADING1_CONTACT','संपर्क केंद्र');
define('TI_SUB_HEADING2_CONTACT','व्यवस्थापक से संपर्क करें');
define('TI_LABEL_CONTACT_ADMIN','व्यवस्थापक');
define('TI_LABEL_CONTACT_SUBJECT','विषय');
define('TI_PLACEHOLDER_CONTACT_SUBJECT','विषय');
define('TI_LABEL_CONTACT_MESSAGE','संदेश');
define('TI_PLACEHOLDER_CONTACT_MESSAGE','संदेश');
define('TI_BUTTON_CONTACT_SEND_MAIL','मेल भेजे');
define('TI_DROPDOWN_CONTACT_ADMIN_NAME','कृपया चुने');
define('TI_TABLE_HEADING_CONTACT_USER_NAME','उपयोगकर्ता नाम');
define('TI_TABLE_HEADING_CONTACT_CATEGORY_EMAIL','उपयोगकर्ता ईमेल');
define('TI_TABLE_HEADING_CONTACT_CATEGORY_NAME','श्रेणी नाम');
define('TI_ALERT_MESSAGE_CONTACT_ADMIN','कृपया मेल भेजने के लिए कम से कम एक उपयोगकर्ता ईमेल / उपयोगकर्ता नाम चुनें');

//------Contactus page------



define('TI_STUDENT_MAIL_MESSAGE','संदेश भेज दिया गया');
define('TI_STUDENT_MAIL_MESSAGE_ERROR','मेल भेजा नहीं गया है '. mysqli_error($con).'.');
define('TI_STUDENT_SUB_HEADING1_MAIL','मेल');
define('TI_STUDENT_SUB_HEADING2_MAIL','संपर्क सूचना');
define('TI_NAME','नाम');
define('TI_CONTACT_ERROR_INFO','कम से कम एक व्यवस्थापक का चयन करें');
define('TI_STUDENT_MAIL_INFO_CENTER_NAME','केंद्र का नाम');
define('TI_STUDENT_MAIL_INFO_ADDRESS','पता');
define('TI_STUDENT_MAIL_INFO_STATE_ZONE','राज्य / क्षेत्र');
define('TI_STUDENT_MAIL_INFO_COUNTRY','देश');
define('TI_STUDENT_MAIL_INFO_PHONE_NO','फोन नंबर');
define('TI_STUDENT_MAIL_INFO_EMAIL','ईमेल');
define('TI_CONTENT_AREA_HEADING1','नई सूचना');
define('TI_CONTENT_AREA_HEADING2','पैकेज खरीदें');
define('TI_CONTENT_AREA_HEADING3','परीक्षा के प्रयासों की संख्या');
define('TI_CONTENT_AREA_HEADING4','परीक्षा में अंक');
define('TI_BUTTON_CHECK_EXAM','चेक');
define('TI_BUTTON_CHECKED_EXAM','चेक किए गए');
define('TI_BUTTON_MARKS_EDIT','अंक जमा करें');
define('TI_LABEL_MARKS_EXAM_EVALUATE_REMARK','टिप्पणी');
define('TI_PLACEHOLDER_MARKS_EXAM_EVALUATE_REMARK','अपनी टिप्पणी लिखें');
define('TI_MAIN_HEADING_FORGOT_PASSWORD','पासवर्ड भूल गए');
define('TI_MAIN_FORGOT_PASSWORD_SIGN_LINK','साइन इन करें?');
define('TI_MAIN_FORGOT_PASSWORD_RESET_BUTTON','पासवर्ड रीसेट लिंक भेजें');
define('TI_MAIN_FORGOT_PASSWORD_SUBMIT_BUTTON','प्रस्तुत');
?>