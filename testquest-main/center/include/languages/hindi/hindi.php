<?php
#########################
#						#
#  English Language		#
#						#
#########################

//------ Wallet Balance-------


define('TI_WALLET_BALANCE_LABEL_WALLET_BALANCE','बटुआ बैलेंस:&nbsp;');
//------Registration-------

define('TI_REGISTRATION_LABEL_NAME_OF_INSTITUTION','संस्था का नाम');
define('TI_REGISTRATION_LABEL_ADDRESS','पता');
define('TI_PLACEHOLDER_REGISTRATION_ADDRESS','पता');
define('TI_REGISTRATION_LABEL_COUNTRY','देश');
define('TI_REGISTRATION_LABEL_COUNTRY_OPTION','देश चुनें');
define('TI_REGISTRATION_LABEL_COUNTY_STATE','क्षेत्र / राज्य');
define('TI_REGISTRATION_LABEL_COUNTY_STATE_OPTION','कृपया देश का पहला चयन करें');
define('TI_REGISTRATION_LABEL_SECRET_QUESTION','गुप्त प्रश्न');
define('TI_REGISTRATION_LABEL_EMAIL_ADDRES','ईमेल पता');
define('TI_REGISTRATION_LABEL_PASSWORD','पासवर्ड');
define('TI_REGISTRATION_LABEL_USERNAME','उपयोगकर्ता नाम');
define('TI_REGISTRATION_BUTTON_SIGNUP','साइन अप करें');
define('TI_MANAGE_REGISTRATION_USERNAME_ERROR','पहले से ही लिया जा चुका है');
define('TI_MANAGE_REGISTRATION_USERNAME_SUCCESS','उपलब्ध');
define('TI_REGISTRATION_ERROR_ALLREADY_EXIT','ईमेल पहले से मौजूद है');
define('TI_REGISTRATION_SUCCESSFULLY_MESSAGE','पंजीकरण सफलतापूर्वक');
define('TI_REGISTRATION_SUCCESSFULLY_MYSQL_ERROR',' त्रुटि पंजीकरण '. mysqli_error($con).'.');
define('TI_SUB_HEADING1_REGISTRATION','केंद्र पंजीकरण');
define('TI_PLACEHOLDER_CENTER_CENTER_PHONE','फोन नंबर');
define('TI_PLACEHOLDER_CENTER_ABOUT_US','हमारे बारे में');
define('TI_DROPDOWN_REGISTRATION_CENTER_NAME','कृपया केंद्र का नाम चुनें');
define('TI_MESSAGE_STUDENT_ADD_SUCCESS_MESSAGE','विद्यार्थी सफलतापूर्वक जोड़ा गया');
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

//------QUESTION TYPE PAGE------
define('TI_MAIN_HEADING_QUESTION_TYPE','प्रश्न प्रकार');
define('TI_SUB_HEADING1_QUESTION_TYPE','प्रश्न प्रकार सूची');
define('TI_TABLE_HEADING_QUESTION_TYPE_QUESTION_TYPE','प्रश्न प्रकार');

//------INDEX PAGEE-------
define('TI_MAIN_HEADING_INDEX_LOGIN','लॉग इन करें');
define('TI_BUTTON_INDEX_FORGOT_PASSWORD','पासवर्ड भूल गए ?');
define('TI_BUTTON_INDEX_LOGIN','लॉग इन करें');
define('TI_BUTTON_INDEX_CENTER_REGISTRATION','केंद्र पंजीकरण');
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
define('TI_MESSAGE_INDEX_MAIL_ERROR','यह ईमेल आईडी हमारे डेटाबेस में मौजूद नहीं है कृपया पुन: प्रयास करें?');
define('TI_MESSAGE_INDEX_LOGOUT_SUCCESSFULY','<b>सफलतापूर्वक लॉगआउट करें!</b>');
define('TI_INDEX_MESSAGE_INFORMATION','<br/><strong>कैसे हो!</strong> कृपया, किसी को अपना पासवर्ड नहीं बताएं');
define('TI_INDEX_MESSAGE_LOGIN_ERROR_EMAIL_PASSWORD_EMPTY_MESSAGE','एक वैध ईमेल और पासवर्ड संयोजन दर्ज करें.'); 
define('TI_INDEX_MESSAGE_LOGIN_ERROR_EMAIL_EMPTY_MESSAGE','कृपया मान्य ईमेल को दर्ज करें।');
define('TI_INDEX_MESSAGE_LOGIN_ERROR_PASSWORD_EMPTY_MESSAGE','कृपया मान्य पासवर्ड दर्ज करें');
define('TI_INDEX_MESSAGE_LOGIN_ERROR','उपयोगकर्ता नाम / पासवर्ड संयोजन गलत है.      <br> कृपया सुनिश्चित करें कि आपकी कैप्स लॉक कुंजी बंद है और पुनः प्रयास करें।');
define('TI_LOGIN_HEADER_SELECT_SECTION','अनुभाग का चयन करें');
define('TI_INDEX_SHOW_PASSWORD','शो पासवर्ड?');
//------COMMON-------
define('TI_TABLE_HEADING_STATUS','स्थिति');
define('TI_TABLE_HEADING_OPTIONS','विकल्प');
define('TI_BUTTON_DEACTIVATE','निष्क्रिय करें');
define('TI_BUTTON_ACTIVATE','सक्रिय');

define('TI_BUTTON_DEACTIVATE_CENTER','अक्रिय');
define('TI_BUTTON_ACTIVATE_CENTER','सक्रिय');

define('TI_BUTTON_PROFILE','प्रोफाइल');
define('TI_BUTTON_EDIT','संपादित करें');
define('TI_BUTTON_DELETE','हटाना');
define('TI_BUTTON_SET_LANGUAGE','डिफॉल्ट सेट करें');
define('TI_BUTTON_VIEW','देखे');
define('TI_BUTTON_BACK','वापस');
define('TI_BUTTON_LIST_OF_RESULT','परिणाम की सूची');
define('TI_BUTTON_ADD_QUESTION','प्रश्न जोड़ें');
define('TI_BUTTON_VIEW_QUESTION','प्रश्न देखें');
define('TI_LOADING_DATA','कृपया प्रतीक्षा करें डेटा लोड हो रहा है'); 
define('TI_BUTTON_CLOSE','बंद करे');
define('TI_HEADING_POPUP_CONFIRMATION', 'पुष्टीकरण!');
define('TI_BUTTON_CONFIRME', 'की पुष्टि करें');
define('TI_BUTTON_CANCEL', 'रद्द करना');
define('TI_MESSAGE_STATUS_DATA_ACTIVE','ज़रूर, आप सक्रिय करना चाहते हैं?');
define('TI_MESSAGE_STATUS_DATA_DEACTIVE','बेशक, आप डिटेक्टिव करना चाहते हैं?');
define('TI_POPUP_LOGIN_HEADER_STUDENT', 'छात्र');
define('TI_POPUP_LOGIN_HEADER_CENTER', 'केंद्र');
define('TI_POPUP_LOGIN_HEADER_ADMIN','व्यवस्थापक');

define('TI_BUTTON_NOTICE_CENTER','केंद्र को नोटिस');
define('TI_BUTTON_NOTICE_STUDENT','छात्र को सूचना');
define('TI_COPY','&copy; '.gmdate('Y'));

define('TI_MESSAGE_POPUP_LANGUAGES_SET_DEFAULT','क्या आप निश्चित हैं, आप इस भाषा को डिफ़ॉल्ट सेट करना चाहते हैं?');
define('TI_HEADER_DROPDOWN_HEADER_HOME','घर');
define('TI_HEADER_DROPDOWN_HEADER_STUDENT','छात्र');
define('TI_HEADER_DROPDOWN_HEADER_CENTER','केंद्र');
define('TI_HEADER_DROPDOWN_HEADER_ADMIN','व्यवस्थापक');
define('TI_HEADER_DROPDOWN_HEADER_FACULTY','अध्यापक');
//------MAIL SETTING PAGE-------
define('TI_MAIN_HEADING_MAIL_SETTING','Mail Setting');
define('TI_SUB_HEADING1_MAIL_SETTING','Edit Mail Setting');
define('TI_LABEL_MAIL_SETTING_HOST_NAME','Host Name(SMTP Server)'); 
define('TI_LABEL_MAIL_SETTING_SMTP_USER_NAME','SMTP User Name');
define('TI_LABEL_MAIL_SETTING_SMTP_PASSWORD','SMTP Password');
define('TI_LABEL_MAIL_SETTING_TCP_PORT','TCP Port');
define('TI_LABEL_MAIL_SETTING_SMTP_SECURE','SMTP secure');
define('TI_INFORMATION_SMTP_SETTING_SMTP_SECURE','<span style="color:#ff0000;font-weitht:bold">Note!</span> Enable TLS encryption, ssl also accepted');
define('TI_LABEL_MAIL_SETTING_SMTP_FROM_MAIL','From Mail');
define('TI_MESSAGE_MAIL_SETTING_SUCCESSFULLY','SMTP setting edited successfully.');
define('TI_MESSAGE_MAIL_SETTING_ERROR',' Error SMTP setting edited '. mysqli_error($con).'.');
define('TI_INFORMATION_SMTP_SETTING_SMTP_SHOW_PASSWORD','Show?');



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
define('TI_LABEL_LANGUAGES_SORT_ORDERY','भाषा क्रमबद्ध');
define('TI_PLACEHOLDER_LANGUAGES_SORT_ORDERY','भाषा क्रमबद्ध');
define('TI_LABEL_LANGUAGES_SET_AS_DEFAULT','भाषा सेट डिफ़ॉल्ट रूप में');
define('TI_PLACEHOLDER_LANGUAGES_SET_AS_DEFAULT','भाषा सेट डिफ़ॉल्ट रूप में');
define('TI_BUTTON_LANGUAGES_ADD_LANGUAGES','भाषा जोड़ें');
define('TI_BUTTON_LANGUAGES_EDIT_LANGUAGES','भाषा संपादित करें');
define('TI_MESSAGE_LANGUAGES_SUCCESSFULLY','भाषा को सफलतापूर्वक जोड़ा गया.');
define('TI_MESSAGE_LANGUAGES_ERROR',' भाषा एडिड में त्रुटि '. mysqli_error($con).'.');
define('TI_TABLE_HEADING_LANGUAGES_NAME','भाषा का नाम');
define('TI_TABLE_HEADING_LANGUAGES_CODE','भाषा कोड');
define('TI_TABLE_HEADING_LANGUAGES_SET_AS_DEFAULT','डिफाल्ट के रूप में सेट');
define('TI_TABLE_HEADING_LANGUAGES_ANS_SET_AS_DEFAULT','डिफ़ॉल्ट रूप');
define('TI_MESSAGE_LANGUAGES_EDIT_SUCCESSFULLY','भाषा सफलतापूर्वक संपादित की गई.');
define('TI_MESSAGE_LANGUAGES_EDIT_ERROR',' त्रुटि भाषा संपादित '. mysqli_error($con).'.');
define('TI_MESSAGE_POPUP_LANGUAGES_DELETE','क्या आप वाकई इस भाषा को हटाना चाहते हैं?');

//------CATEGORY PAGE------
define('TI_MAIN_HEADING_CATEGORY','श्रेणी प्रबंधित करें');
define('TI_SUB_HEADING1_CATEGORY','श्रेणी सूची');
define('TI_SUB_HEADING2_CATEGORY','श्रेणी जोड़ना');
define('TI_SUB_HEADING3_CATEGORY','श्रेणी संपादित करें');
define('TI_TABLE_HEADING_CATEGORY_CATEGORY_NAME','वर्ग नाम');
define('TI_LABEL_CATEGORY_NAME_CATEGORY_NAME','वर्ग नाम');
define('TI_BUTTON_CATEGORY_ADD_CATEGORY','श्रेणी जोड़ना');
define('TI_MESSAGE_POPUP_CATEGORY_DELETE','क्या आप वाकई इस श्रेणी को हटाना चाहते हैं?');
define('TI_MESSAGE_CATEGORY_ERROR_ALLREADY_EXIT',' पहले से ही मौजूद है।');
define('TI_MESSAGE_CATEGORY_SUCCESSFULLY',' सफलतापूर्वक शामिल.');
define('TI_MESSAGE_CATEGORY_ERROR',' Eआरआरआर श्रेणी को जोड़ना '. mysqli_error($con).'.');
define('TI_BUTTON_CATEGORY_EDIT_CATEGORY','श्रेणी संपादित करें');
define('TI_MESSAGE_CATEGORY_EDIT_SUCCESSFULLY',' सफलतापूर्वक संपादित');
define('TI_PLACEHOLDER_CATEGORY_CATEGORYNAME','वर्ग नाम');


//------SUB-CATEGORY PAGE------
define('TI_MAIN_HEADING_SUBCATEGORY','उपश्रेणी प्रबंधित करें');
define('TI_SUB_HEADING1_SUBCATEGORY','उपश्रेणी सूची');
define('TI_SUB_HEADING2_SUBCATEGORY','उपश्रेणी जोड़ें');
define('TI_SUB_HEADING3_SUBCATEGORY','उपश्रेणी संपादित करें');
define('TI_TABLE_HEADING_SUBCATEGORY_CATEGORY_NAME','वर्ग नाम');
define('TI_TABLE_HEADING_SUBCATEGORY_SUBCATEGORY_NAME','उपश्रेणी नाम');
define('TI_TABLE_HEADING_SUBCATEGORY_SUBJECT_NAME','विषय नाम');
define('TI_LABEL_SUBCATEGORY_CATEGORY_NAME','वर्ग नाम');
define('TI_DROPDOWN_CATEGORY_NAME','कृपया श्रेणी का नाम चुनें');
define('TI_LABEL_SUBCATEGORY_SUBJECT_NAME','विषय नाम');
define('TI_DROPDOWN_SUBCATEGORY_QUESTION_SELECT_SUBJECT_NAME','विषय का नाम चुनें');
define('TI_LABEL_SUBCATEGORY_SUBCATEGORY_NAME','उपश्रेणी नाम');
define('TI_BUTTON_SUBCATEGORY_ADD_SUBCATEGORY','उपश्रेणी जोड़ें');
define('TI_MESSAGE_SUBCATEGORY_ERROR_ALLREADY_EXIT',' पहले से ही मौजूद है.');
define('TI_MESSAGE_SUBCATEGORY_SUCCESSFULLY','उपश्रेणी सफलतापूर्वक जोड़ा गया।');
define('TI_MESSAGE_SUBCATEGORY_ERROR',' उपश्रेणी जोड़ने में त्रुटि '. mysqli_error($con).'.');
define('TI_BUTTON_SUBCATEGORY_EDIT_CATEGORY','उपश्रेणी संपादित करें');
define('TI_MESSAGE_SUBCATEGORY_EDIT_SUCCESSFULLY','उपश्रेणी सफलतापूर्वक संपादित।');
define('TI_PLACEHOLDER_SUBCATEGORY_SUBCATEGORYNAME','उपश्रेणी नाम');
define('TI_MESSAGE_POPUP_SUBCATEGORY_DELETE','क्या आप निश्चित हैं, आप इस उपश्रेणी को हटाना चाहते हैं');
//------SUBJECT PAGE------
define('TI_MAIN_HEADING_SUBJECT','विषय प्रबंधित करें');
define('TI_SUB_HEADING1_SUBJECT','विषय सूची');
define('TI_SUB_HEADING2_SUBJECT','विषय जोड़ें');
define('TI_SUB_HEADING3_SUBJECT','विषय संपादित करें');
define('TI_TABLE_HEADING_SUBJECT_SUBJECT_NAME','विषय नाम');
define('TI_TABLE_HEADING_SUBJECT_TOTAL_QUESTION','Total Question');
define('TI_TABLE_HEADING_SUBJECT_TOTAL_MARKS','Total Marks');
define('TI_LABEL_SUBJECT_SUBJECT_NAME','विषय नाम');
define('TI_BUTTON_SUBJECT_ADD_SUBJECT','विषय जोड़ें');
define('TI_BUTTON_SUBJECT_EDIT_SUBJECT','विषय संपादित करें');
define('TI_MESSAGE_SUBJECT_ERROR_ALLREADY_EXITS','पहले से ही मौजूद है');
define('TI_MESSAGE_SUBJECT_SUCCESSFULLY','विषय सफलतापूर्वक जोड़ा गया।');
define('TI_MESSAGE_SUBJECT_ERROR',' त्रुटि विषय जोड़ना '. mysqli_error($con).'.');
define('TI_MESSAGE_POPUP_SUBJECT_DELETE','क्या आप वाकई इस विषय को हटाना चाहते हैं?');
define('TI_MESSAGE_SUBJECT_SUCCESSFULLY_EDIT','विषय सफलतापूर्वक संपादित.');
define('TI_PLACEHOLDER_SUBJECT_SUBJECTNAME','विषय नाम');

//------VIEW QUESTION, ADD QUESTION, EDIT QUESTION PAGE------
define('TI_MAIN_HEADING_VIEWQUESTION','प्रश्न प्रबंधित करें');
define('TI_SUB_HEADING1_VIEWQUESTION','प्रश्न सूची');
define('TI_SUB_HEADING2_VIEWQUESTION','प्रश्न संपादित करें');
define('TI_SUB_HEADING3_VIEWQUESTION','प्रश्न जोड़ें');
define('TI_SUB_HEADING3_VIEWQUESTION_TYPE_1','&nbsp;(निम्नलिखित को मिलाएं)');
define('TI_SUB_HEADING3_VIEWQUESTION_TYPE_2','&nbsp;(खली जगह भरें)');
define('TI_SUB_HEADING3_VIEWQUESTION_TYPE_3','&nbsp;(बहु उत्तर)');
define('TI_SUB_HEADING3_VIEWQUESTION_TYPE_4','&nbsp;(अनुच्छेद)');
define('TI_SUB_HEADING3_VIEWQUESTION_TYPE_5','&nbsp;(एकल उत्तर)');
define('TI_SUB_HEADING3_VIEWQUESTION_TYPE_6','&nbsp;(वीडियो)');
define('TI_SUB_HEADING3_VIEWQUESTION_TYPE_7','&nbsp;(ऑडियो)');
define('TI_TABLE_HEADING_VIEWQUESTION_NO','संख्या'); 
define('TI_TABLE_HEADING_VIEWQUESTION_ID','प्रश्न आईडी'); 
define('TI_TABLE_HEADING_VIEWQUESTION_QUESTION','प्रश्न');
define('TI_TABLE_HEADING_VIEWQUESTION_SUB_OPTION','विकल्प');
define('TI_TABLE_HEADING_VIEWQUESTION_PARAGRAPH','अनुच्छेद');
define('TI_TABLE_QUESTION_CHOICES_NO','<strong>संख्या.</strong>');
define('TI_TABLE_QUESTION_CHOICES_CORRECT','<strong>सही</strong>');
define('TI_TABLE_QUESTION_CHOICES_CHOICES','<strong>विकल्प</strong>');
define('TI_MESSAGE_POPUP_VIEWQUESTION_DELETE','क्या आप वाकई इस सवाल को हटाना चाहते हैं?');
define('TI_LABEL_VIEWQUESTION_QUESTION','प्रश्न');
define('TI_LABEL_VIEWQUESTION_ANSWER_TYPE','उत्तर प्रकार');
define('TI_DROPDOWN_VIEWQUESTION_QUESTION_SELECT_ANSWER_TYPE','उत्तर प्रकार का चयन करें');
define('TI_DROPDOWN_VIEWQUESTION_SINGLE_SELECTION','एकल चयन');
define('TI_DROPDOWN_VIEWQUESTION_MULTIPLE_SELECTION','एकाधिक चयन');
define('TI_DROPDOWN_VIEWQUESTION_TRUEFALSE_SELECTION','सही / असत्य चयन');
define('TI_LABEL_VIEWQUESTION_ENTER_CHOICES','विकल्प दर्ज करें');
define('TI_LABEL_VIEWQUESTION_SET_MARKS','अंक');
define('TI_LABEL_VIEWQUESTION_DIFFICULTY_LEVEL','कठिनाई स्तर');
define('TI_LABEL_VIEWQUESTION_HINT','संकेत');
define('TI_LABEL_VIEWQUESTION_EXPLANATION','व्याख्या');
define('TI_LABEL_VIEWQUESTION_QUESTIONS','प्रश्न&nbsp;');
define('TI_LABEL_VIEWQUESTION_QUESTIONS_PARAGRAPH','प्रश्न (पैराग्राफ़)&nbsp;');
define('TI_LABEL_VIEWQUESTION_OPTIONS','विकल्प&nbsp;');
define('TI_LABEL_VIEWQUESTION_QUESTIONS_VIDEO_PARAGRAPH','प्रश्न वीडियो (पैराग्राफ)&nbsp;');
define('TI_LABEL_VIEWQUESTION_QUESTIONS_AUDIO_PARAGRAPH','प्रश्न ऑडियो (पैराग्राफ)&nbsp;');
define('TI_BUTTON_VIEWQUESTION_EDIT_QUESTION','प्रश्न संपादित करें');
define('TI_BUTTON_VIEWQUESTION_ADD_QUESTION','प्रश्न जोड़ें');
define('TI_MESSAGE_VIEWQUESTION_ERROR',' प्रश्न जोड़ने में त्रुटि.'. mysqli_error($con).'.');
define('TI_MESSAGE_VIEWQUESTION_SUCCESSFULLY','प्रश्न सफलतापूर्वक संपादित');
define('TI_MESSAGE_VIEWQUESTION_SUCCESSFULLY_ADD','प्रश्न सफलतापूर्वक जोड़ा गया');
define('TI_DROPDOWN_VIEWQUESTION_SELECT_SUBJECT','विषय चुनें');
define('TI_LABEL_VIEWQUESTION_SUBJECT_NAME','विषय नाम');
define('TI_PLACEHOLDER_VIEWQUESTION_SETMARKS','अंक');
define('TI_PLACEHOLDER_VIEWQUESTION_WRITE_QUESTION','सवाल लिखो');
define('TI_PLACEHOLDER_VIEWQUESTION_HINT','संकेत लिखें');
define('TI_PLACEHOLDER_VIEWQUESTION_EXPLANATION','स्पष्टीकरण लिखें');
define('TI_LABEL_QUESTION_MARKS','अंक');
define('TI_PLACEHOLDER_VIEWQUESTION_LEFT_OPTION','Left Option');
define('TI_PLACEHOLDER_VIEWQUESTION_RIGHT_OPTION','Right Option');
define('TI_PLACEHOLDER_VIEWQUESTION_ANSWER_OPTION','Answer Option');
define('TI_PLACEHOLDER_VIEWQUESTION_LEFT_TITLE','Left Title');
define('TI_PLACEHOLDER_VIEWQUESTION_RIGHT_TITLE','Right Title');
define('TI_LABEL_VIEWQUESTION_LEFT_OPTION','Left Option');
define('TI_LABEL_VIEWQUESTION_RIGHT_OPTION','Right Option');
define('TI_LABEL_VIEWQUESTION_ANSWER_OPTION','Answer Option');
define('TI_LABEL_VIEWQUESTION_LEFT_TITLE','Left Title');
define('TI_LABEL_VIEWQUESTION_RIGHT_TITLE','Right Title');
define('TI_LABEL_VIEWQUESTION_TOTAL_OPTIONS','कुल विकल्प');
define('TI_LABEL_VIEWQUESTION_TOTAL_QUESTIONS','कुल सवाल');
define('TI_DROPDOWN_VIEWQUESTION_TOTAL_OPTIONS','कृपया कुल विकल्प चुनें');
define('TI_DROPDOWN_VIEWQUESTION_TOTAL_QUESTIONS','कृपया कुल प्रश्न का चयन करें');
define('TI_LABEL_VIEWQUESTION_OPTION','विकल्प');
define('TI_PLACEHOLDER_VIEWQUESTION_OPTION','विकल्प');
define('TI_PLACEHOLDER_VIEWQUESTION_ANSWER','उत्तर');
define('TI_DROPDOWN_VIEWQUESTION_ANSWER_TYPE','कृपया जोन / राज्य चुनें');
define('TI_DROPDOWN_SINGLE_SELECTION_RADIO_BUTTON_TYPE','एकल चयन (रेडियो बटन प्रकार)');
define('TI_DROPDOWN_MULTI_SELECTION_CHECK_BOX_BUTTON_TYPE','मल्टी चयन (चेक बॉक्स बटन प्रकार)');
define('TI_QUESTION_EDIT_MESSAGE','प्रश्न सफलतापूर्वक संपादित.');
define('TI_QUESTION_EDIT_MYSQL_ERROR',' त्रुटि प्रश्न संपादित '. mysqli_error($con).'.');
define('TI_QUESTION_ADD_MESSAGE','प्रश्न सफलतापूर्वक जोड़ा गया.');
define('TI_QUESTION_ADD_MYSQL_ERROR',' त्रुटि प्रश्न जोड़ा गया '. mysqli_error($con).'.');

//------EXAM PAGE------
define('TIMESSAGE_EXAM_NOTICE_EXAM_FREE','यदि परीक्षा मुफ़्त है तो शून्य रखो (जैसे: 0.00)');
define('TI_LABEL_EXAM_AVAILABLE_QUESTIONS','उपलब्ध प्रश्न:&nbsp;');
define('TI_LABEL_EXAM_QUESTIONSTOBESHOWN','&nbsp;&nbsp;&nbsp;&nbsp;प्रश्नों को परीक्षा में दिखाया जाएगा');
define('TI_INFORMATION_EXAM_NOSUBJECTCHOOSE','इस उपश्रेणी में कोई विषय नहीं है');
define('TI_MAIN_HEADING_EXAM','परीक्षा का प्रबंधन करें');
define('TI_SUB_HEADING1_EXAM','परीक्षा सूची');
define('TI_SUB_HEADING2_EXAM','परीक्षा जोड़ें');
define('TI_SUB_HEADING3_EXAM','परीक्षा संपादित करें');
define('TI_TABLE_HEADING_EXAM_CATEGORY_NAME','वर्ग नाम'); 
define('TI_TABLE_HEADING_EXAM_SUBCATEGORY_NAME','उपश्रेणी नाम'); 
define('TI_TABLE_HEADING_EXAM_SUBJECT_NAME','विषय नाम'); 
define('TI_TABLE_HEADING_EXAM_EXAM_NAME','परीक्षा का नाम'); 
define('TI_TABLE_HEADING_EXAM_DATE','परीक्षा तिथि');
define('TI_TABLE_HEADING_EXAM_FEE','परीक्षा शुल्क');
define('TI_INFORMATION_EXAM_FEE_EXAM','मुफ्त');
define('TI_LABEL_EXAM_CATEGORY_NAME','वर्ग नाम');
define('TI_DROPDOWN_EXAM_CATEGORY_NAME','कृपया श्रेणी का नाम चुनें');
define('TI_LABEL_EXAM_SUB_CATEGORY_NAME','उपश्रेणी नाम');
define('TI_LABEL_EXAM_EXAM_FEE','परीक्षा शुल्क');
define('TI_LABEL_EXAM_SUBJECT_NAME','विषय नाम');
define('TI_DROPDOWN_EXAM_SELECT_CATEGORY_FIRST','श्रेणी का नाम प्रथम चुनें');
define('TI_DROPDOWN_EXAM_SELECT_SUB_CATEGORY_FIRST','उपश्रेणी का नाम चुनें सबसे पहले');
define('TI_LABEL_EXAM_EXAMNAME','परीक्षा का नाम');
define('TI_LABEL_EXAM_EXAM_DATE_FROM','परीक्षा तिथि');
define('TI_LABEL_EXAM_EXAM_DURATION','परीक्षा अवधि (मिनट में)');
define('TI_LABEL_EXAM_PASSING_PERCENTAGE','पासिंग प्रतिशत (% में)');
define('TI_LABEL_EXAM_RE_EXAM_DAY','पुनः परीक्षा');
define('TI_LABEL_EXAM_NEGATIVE_MARKING','नकारात्मक चिह्नित');
define('TI_LABEL_EXAM_NEGATIVE_MARKS','नकारात्मक अंक');
define('TI_LABEL_EXAM_TERMS_CONDITION','नियम व शर्त');
define('TI_LABEL_EXAM_RESULT_ONMAIL',' मेल पर परिणाम');
define('TI_BUTTON_EXAM_CREATE_EXAM','परीक्षा बनाएं');
define('TI_MESSAGE_POPUP_EXAM_DELETE','क्या आप वाकई इस परीक्षा को हटाना चाहते हैं?');
define('TI_MESSAGE_EXAM_EXAM_ERROR_ALLREADY_EXIT','परीक्षा पहले से मौजूद है'); 
define('TI_MESSAGE_EXAM_SUCCESSFULLY','परीक्षा सफलतापूर्वक जोड़ दी गई है.');
define('TI_MESSAGE_EXAM_ERROR',' परीक्षा जोड़ने में त्रुटि.'. mysqli_error($con).'.');
define('TI_LABEL_EXAM_STUDENT_CENTER','केंद्र का नाम');
define('TI_DROPDOWN_EXAM_CENTER_NAME','कृपया केंद्र का नाम चुनें');
define('TI_BUTTON_EXAM_CREATE_EXAM_EDIT','परीक्षा संपादित करें');
define('TI_MESSAGE_EXAM_EDIT_SUCCESS_MESSAGE','परीक्षा सफलतापूर्वक संपादित की गई है.');
define('TI_INFORMATION_EXAM_RE_EXAM_DAY_NOTICE','  <b>यदि आप परीक्षा लेते हैं तो फिर दिन के बाद परीक्षा दिखाते हैं</b>');
define('TI_DROPDOWN_EXAM_SELECT_SUB_CATEGORY','उपश्रेणी नाम का चयन करें');
define('TI_PLACEHOLDER_EXAM_EXAM_FEE','परीक्षा शुल्क');
define('TI_PLACEHOLDER_EXAM_EXAMNAME','परीक्षा का नाम');
define('TI_PLACEHOLDER_EXAM_EXAM_DATE_FROM','परीक्षा तिथि एमएम / डीडी / वाई वाई वाई वाई');
define('TI_PLACEHOLDER_EXAM_EXAM_DURATION','परीक्षा अवधि (मिनट में)');
define('TI_PLACEHOLDER_EXAM_PASSING_PERCENTAGE','पासिंग प्रतिशत (% में)');
define('TI_PLACEHOLDER_EXAM_RE_EXAM_DAY','दोबारा परीक्षा दिवस');
define('TI_PLACEHOLDER_EXAM_NEGATIVE_MARKS','नकारात्मक अंक');
define('TI_PLACEHOLDER_EXAM_TERMS_CONDITION','नियम व शर्त');
define('TI_PLACEHOLDER_EXAM_QUESTIONSTOBESHOWN','प्रश्नों को परीक्षा में दिखाया जाएगा');
define('TI_PLACEHOLDER_EXAM_TAB_NAME','टैब नाम');
define('TI_PLACEHOLDER_EXAM_TAB_QUESTION_IDS','प्रश्न आईडी');
define('TI_INFORMATION_EXAM_QUESTION_IDS','<span style="color:#ff0000;font-weitht:bold">ध्यान दें!</span><b> प्रश्नों को अलग अल्पविराम के साथ रखें</b>');
define('TI_INFORMATION_VIEW','देखे ');
define('TI_INFORMATION_QUESTION','प्रश्न ');
define('TI_LABEL_EXAM_RESULT_DISPLAY_AFTER_EXAM','परीक्षा के बाद परिणाम प्रदर्शित करें');

//------CENTER PAGE------
define('TI_MAIN_HEADING_CENTER','केंद्र का प्रबंधन करें');
define('TI_SUB_HEADING1_CENTER','केंद्र सूची');
define('TI_SUB_HEADING2_CENTER','केंद्र जोड़ें');
define('TI_SUB_HEADING3_CENTER','केंद्र संपादित करें');
define('TI_TABLE_HEADING_CENTER_NAME','केंद्र का नाम');
define('TI_TABLE_HEADING_CENTER_USER_NAME','उपयोगकर्ता नाम');
define('TI_TABLE_HEADING_CENTER_CODE','केंद्र कोड');
define('TI_TABLE_HEADING_CENTER_EMAIL','ईमेल');
define('TI_LABEL_CENTER_CENTER_CODE','केंद्र कोड');
define('TI_LABEL_CENTER_CENTER_NAME','केंद्र का नाम');
define('TI_LABEL_CENTER_CENTER_ADDRESS','केंद्र पता');
define('TI_LABEL_CENTER_CENTER_EMAIL','केंद्र ईमेल');
define('TI_LABEL_CENTER_CENTER_USER_NAME','केंद्र उपयोगकर्ता नाम');
define('TI_LABEL_CENTER_CENTER_PASSWORD','केंद्र पासवर्ड');
define('TI_BUTTON_CENTER_ADD_CENTER','केंद्र जोड़ें');
define('TI_BUTTON_CENTER_EDIT_CENTER','केंद्र संपादित करें');
define('TI_MESSAGE_POPUP_CENTER_DELETE','क्या आप वाकई इस केंद्र को हटाना चाहते हैं?');
define('TI_MESSAGE_CENTER_ERROR_ALLREADY_EXIT','ईमेल पहले से मौजूद है');
define('TI_MESSAGE_CENTER_SUCCESSFULLY',' केंद्र सफलतापूर्वक जोड़ा गया है');
define('TI_MESSAGE_CENTER_ERROR',' त्रुटि केंद्र जोड़ना '. mysqli_error($con).'.');
define('TI_PLACEHOLDER_CENTER_CENTER_NAME','केंद्र का नाम');
define('TI_PLACEHOLDER_CENTER_CENTER_ADDRESS','केंद्र पता');
define('TI_PLACEHOLDER_CENTER_CENTER_EMAIL_ADDRESS','ईमेल पता'); 
define('TI_PLACEHOLDER_CENTER_USERNAME','उपयोगकर्ता नाम'); 
define('TI_PLACEHOLDER_CENTER_PASSWORD','पासवर्ड'); 
define('TI_MESSAGE_CENTER_SUCCESSFULLY_EDIT','केंद्र सफलतापूर्वक संपादित');
define('TI_LABEL_CENTER_ABOUT_US','हमारे बारे में');
define('TI_LABEL_CENTER_CENTER_PHONE','केंद्र फोन नंबर');
define('TI_LABEL_CENTER_CENTER_LOGO','केंद्र लोगो');
define('TI_POPUP_HEADING_CENTER_CENTER_PROFILE','Center_profile');
define('TI_LABEL_CENTER_SUBJECT_CENTER','विषय नाम');
define('TI_DROPDOWN_CENTER_SUBJECT_NAME','कृपया विषय का नाम चुनें');

//------STUDENT PAGE------
define('TI_MAIN_HEADING_STUDENT','छात्र को प्रबंधित करें');
define('TI_SUB_HEADING1_STUDENT','छात्र सूची');
define('TI_SUB_HEADING2_STUDENT','छात्र जोड़ें');
define('TI_SUB_HEADING3_STUDENT','छात्र को संपादित करें');
define('TI_TABLE_HEADING_STUDENT_ACCOUNTNO','खाता क्रमांक.');
define('TI_TABLE_HEADING_CATEGORY_NAME','वर्ग नाम');
define('TI_TABLE_HEADING_STUDENT_CENTER_NAME','केंद्र का नाम');
define('TI_TABLE_HEADING_STUDENT_NAME','छात्र का नाम');
define('TI_TABLE_HEADING_SUBCATEGORY_NAME','उपश्रेणी नाम');;
define('TI_LABEL_STUDENT_CATEGORY_CATEGORY_NAME','वर्ग नाम');
define('TI_DROPDOWN_STUDENT_SELECT_CATEGORY','श्रेणी का चयन करें');
define('TI_LABEL_STUDENT_STUDENT_CENTER','केंद्र का नाम');
define('TI_DROPDOWN_STUDENT_SELECT_CENTER','केंद्र का चयन करें');
define('TI_LABEL_STUDENT_STUDENT_NAME','छात्र का नाम');
define('TI_LABEL_STUDENT_FATHER_NAME','पिता का नाम');
define('TI_LABEL_STUDENT_MOTHER_NAME','मां का नाम');
define('TI_LABEL_STUDENT_DOB','जन्म की तारीख');
define('TI_LABEL_STUDENT_ADDRESS','पता');
define('TI_LABEL_STUDENT_PHONE','फोन नंबर');
define('TI_LABEL_STUDENT_EMAIL','ईमेल');
define('TI_LABEL_STUDENT_USER_NAME','उपयोगकर्ता नाम');
define('TI_LABEL_STUDENT_PASSWORD','पासवर्ड');
define('TI_BUTTON_STUDENT_ADD_STUDENT','छात्र जोड़ें');
define('TI_BUTTON_STUDENT_EDIT_STUDENT','छात्र को संपादित करें');
define('TI_MESSAGE_POPUP_STUDENT_DELETE','क्या आप वाकई इस छात्र को हटाना चाहते हैं?');
define('TI_PLACEHOLDER_STUDENT_STUDENT_NAME','छात्र का नाम');
define('TI_PLACEHOLDER_STUDENT_FATHER_NAME','पिता का नाम');
define('TI_PLACEHOLDER_STUDENT_MOTHER_NAME','मां का नाम');
define('TI_PLACEHOLDER_STUDENT_DOB','जन्म की तारीख');
define('TI_PLACEHOLDER_STUDENT_ADDRESS','पता');
define('TI_PLACEHOLDER_STUDENT_PHONE','फोन नंबर');
define('TI_PLACEHOLDER_STUDENT_EMAIL','ईमेल पता');
define('TI_PLACEHOLDER_STUDENT_USER_NAME','उपयोगकर्ता नाम');
define('TI_PLACEHOLDER_STUDENT_PASSWORD','पासवर्ड');
define('TI_MESSAGE_STUDENT_ERROR_ALLREADY_EXIT','ईमेल पहले से मौजूद है');
define('TI_MESSAGE_STUDENT_SUCCESSFULLY','छात्र सफलतापूर्वक जोड़ा.');
define('TI_MESSAGE_STUDENT_SUCCESSFULLY_EDIT','छात्र सफलतापूर्वक संपादित.');
define('TI_MESSAGE_STUDENT_ERROR',' छात्र जोड़ने में त्रुटि '. mysqli_error($con).'.');
define('TI_POPUP_HEADING_STUDENT_STUDENT_PROFILE','Student_Profile');
define('TI_LABEL_STUDENT_STUDENT_IMAGE','छात्र छवि');
define('TI_LABEL_STUDENT_STUDENT_STATUS','स्टूडेंट दर्जा');
define('TI_INFORMATION_STUDENT_DEACTIVATE','निष्क्रिय');
define('TI_INFORMATION_STUDENT_ACTIVATE','सक्रिय');
//------CHANGEPASSWORD PAGE------
define('TI_MAIN_HEADING_CHANGEPASSWORD','पासवर्ड बदलें प्रबंधित करें');
define('TI_SUB_HEADING1_CHANGEPASSWORD','पासवर्ड बदलें');
define('TI_LABEL_CHANGEPASSWORD_CURRENT_PASSWORD',' वर्तमान पासवर्ड');
define('TI_LABEL_CHANGEPASSWORD_NEW_PASSWORD',' नया पासवर्ड');
define('TI_LABEL_CHANGEPASSWORD_CONFIRM_PASSWORD',' नए पासवर्ड की पुष्टि करें');
define('TI_BUTTON_CHANGEPASSWORD_UPDATE_PASSWORD','पासवर्ड अपडेट करें');
define('TI_MESSAGE_CHANGEPASSWORD_ERROR_CURRENT_PASSWORD_EMPTY','वर्तमान पासवर्ड खाली है');
define('TI_MESSAGE_CHANGEPASSWORD_ERROR_NEW_PASSWORD_EMPTY','नया पासवर्ड खाली है');
define('TI_MESSAGE_CHANGEPASSWORD_ERROR_CONFIRM_PASSWORD_EMPTY','पासवर्ड की पुष्टि करें ,रिक्त है');
define('TI_MESSAGE_CHANGEPASSWORD_ERROR_PASSWORD_MATCH','पासवर्ड पुष्टिकरण विफल हुआ नया पासवर्ड और कन्फर्म पासवर्ड समान होना चाहिए');
define('TI_MESSAGE_CHANGEPASSWORD_SUCCESSFULLY','पासवर्ड सफलतापूर्वक बदल दिया गया है');
define('TI_MESSAGE_CHANGEPASSWORD_ERROR','पासवर्ड परिवर्तन विफल हुआ');
define('TI_MESSAGE_CHANGEPASSWORD_CURRENT_PASSWORD_WRONG','वर्तमान पासवर्ड गलत है');
define('TI_MESSAGE_OLD_PASSWORD_WRONG','पासवर्ड मैच नहीं कर रहा है! कृपया पुन: प्रयास करें');

define('TI_PLACEHOLDER_CHANGEPASSWORD_CURRENT_PASSWORD','वर्तमान पासवर्ड');
define('TI_PLACEHOLDER_CHANGEPASSWORD_NEW_PASSWORD','नया पासवर्ड');
define('TI_PLACEHOLDER_CHANGEPASSWORD_CONFIRM_NEW_PASSWORD','नए पासवर्ड की पुष्टि करें');
//------NOTICE PAGE------
define('TI_MAIN_HEADING_NOTICE','नोटिस प्रबंधित करें');
define('TI_SUB_HEADING1_NOTICE','सूचना सूची');
define('TI_SUB_HEADING2_NOTICE','नोटिस जोड़ें');
define('TI_SUB_HEADING3_NOTICE','नोटिस संपादित करें');
define('TI_TABLE_HEADING_NOTICE_NOTICE_SUBJECT','सूचना का विषय');
define('TI_TABLE_HEADING_NOTICE_DATE','तारीख');
define('TI_TABLE_HEADING_NOTICE_NOTICE','नोटिस');
define('TI_LABEL_NOTICE_NOTICE_SUBJECT','सूचना का विषय');
define('TI_LABEL_NOTICE_DATE','तारीख');
define('TI_LABEL_NOTICE_NOTICE','नोटिस');
define('TI_BUTTON_NOTICE_ADD_NOTICE','नोटिस जोड़ें');
define('TI_PLACEHOLDER_NOTICE_SUBJECT','विषय');
define('TI_PLACEHOLDER_NOTICE_DATE','तारीख');
define('TI_PLACEHOLDER_NOTICE_NOTICE','नोटिस');
define('TI_MESSAGE_NOTICE_SUCCESSFULLY','सूचना सफलतापूर्वक जोड़ा गया है।');
define('TI_MESSAGE_NOTICE_ERROR',' त्रुटि नोटिस जोड़ना '. mysqli_error($con).'.');
define('TI_MESSAGE_POPUP_NOTICE_DELETE','क्या आप वाकई इस सूचना को हटाना चाहते हैं?');
define('TI_MESSAGE_NOTIC_SUCCESSFULLY_EDIT','सूचना सफलतापूर्वक संपादित की गई है.');
define('TI_BUTTON_NOTICE_EDIT_NOTICE','नोटिस संपादित करें');
define('TI_BUTTON_NOTICESTUDENT_DEPOSITE','&nbsp;जमा किया');
//------NOTICE-STUDENT PAGE------
define('TI_MAIN_HEADING_NOTICESTUDENT','छात्रों के लिए सूचना प्रबंधित करें');
define('TI_SUB_HEADING1_NOTICESTUDENT','छात्र सूची');
define('TI_SUB_HEADING2_NOTICESTUDENT','नोटिस जोड़ें');
define('TI_TABLE_HEADING_NOTICESTUDENT_CATEGORY_NAME','वर्ग नाम');
define('TI_TABLE_HEADING_NOTICESTUDENT_SUBCATEGORY_NAME','उपश्रेणी नाम');
define('TI_TABLE_HEADING_NOTICESTUDENT_CENTER_NAME','केंद्र का नाम');
define('TI_TABLE_HEADING_NOTICESTUDENT_STUDENT_NAME','छात्र का नाम');
define('TI_TABLE_HEADING_NOTICESTUDENT_FATHER_NAME','पिता का नाम');
define('TI_BUTTON_NOTICESTUDENT_CHECKALL','&nbsp;सभी को सेलेक्ट कर');
define('TI_BUTTON_NOTICESTUDENT_SUBMIT','सबमि');
define('TI_MESSAGE_NOTICESTUDENT_SUCCESSFULLY','सूचना सफलतापूर्वक भेजी गयी');
define('TI_MESSAGE_NOTICESTUDENT_ERROR',' त्रुटि नोटिस जोड़ा विफल रहा' . mysqli_error($con).'.');
define('TI_MESSAGE_NOTICESTUDENT_ERROR_SELECT_STUDENT_FIRST','कृपया कम से कम एक छात्र का चयन करें');


//------NOTICE-STUDENT PAGE------
define('TI_MAIN_HEADING_ADMINNOTICECENTER','नोटिस प्रबंधित करें');
define('TI_SUB_HEADING1_ADMINNOTICECENTER','सूचना सूची');
define('TI_TABLE_HEADING_ADMINNOTICECENTER_HASH_NOTICE','#');
define('TI_BUTTON_DELETE_NOTICE','हटाना');



//------NOTICE-CENTER PAGE------
define('TI_MAIN_HEADING_NOTICECENTER','सेंटर के लिए सूचना प्रबंधित करें');
define('TI_SUB_HEADING1_NOTICECENTER','केंद्र सूची');
define('TI_TABLE_HEADING_NOTICECENTER_CENTER_NAME','केंद्र का नाम');
define('TI_BUTTON_NOTICECENTER_CHECKALL','&nbsp;सभी को सेलेक्ट कर');
define('TI_BUTTON_NOTICECENTER_SUBMIT','सबमिट');
define('TI_MESSAGE_NOTICECENTER_SUCCESSFULLY','सूचना सफलतापूर्वक भेजा गया है');
define('TI_MESSAGE_NOTICECENTER_ERROR',' नोटिस को ऐड करने में त्रुटी है' . mysqli_error($con).'.');
define('TI_MESSAGE_NOTICECENTER_ERROR_SELECT_CENTER_FIRST','कृपया केंद्र का नाम पहले चुनें');
//------SELECTRESULT PAGE------
define('TI_MAIN_HEADING_SELECTRESULT','परिणाम देखें');
define('TI_SUB_HEADING1_SELECTRESULT','परिणाम देखें');
define('TI_LABEL_SELECTRESULT_CATEGORY_NAME','वर्ग नाम');
define('TI_LABEL_SELECTRESULT_CENTER_NAME','केंद्र का नाम');
define('TI_DROPDOWN_SELECTRESULT_CENTER_NAME','कृपया केंद्र का नाम चुनें');
define('TI_DROPDOWN_SELECTRESULT_CATEGORY_NAME','कृपया श्रेणी का नाम चुनें');
define('TI_BUTTON_SELECTRESULT_SEARCH_STUDENT','छात्र खोजें');
define('TI_TABLE_HEADING_SELECTRESULT_STUDENT_NAME','छात्र का नाम');
define('TI_TABLE_HEADING_SELECTRESULT_CENTER_NAME','केंद्र का नाम');
define('TI_TABLE_HEADING_SELECTRESULT_CATEGORY_NAME','वर्ग नाम');
define('TI_SUB_HEADING3_SELECTRESULT','परिणाम खोजें');
//------RESULTLIST PAGE------
define('TI_MAIN_HEADING_RESULTLIST','परिणाम: ');
define('TI_SUB_HEADING1_RESULTLIST','इतिहास का परिणाम');
define('TI_LABEL_RESULTLIST_EXAM_NAME','परीक्षा का नाम');
define('TI_LABEL_RESULTLIST_CATEGORY_NAME','वर्ग नाम');
define('TI_LABEL_RESULTLIST_SUB_CATEGORY_NAME','उपश्रेणी नाम');
define('TI_LABEL_RESULTLIST_SUBJECT_NAME','विषय नाम');
define('TI_LABEL_RESULTLIST_TAKE_EXAM_DATE','परीक्षा तिथि लें');
define('TI_BUTTON_RESULTLIST_VIEW_RESULT','परिणाम देखें');
//------HOME PAGE------
define('TI_MANAGE_HEADING_HOME','केंद्र डैशबोर्ड');
define('TI_SUBHEADING1_HOME','वर्ग');//2
define('TI_SUBHEADING2_HOME','परीक्षा');
define('TI_HOME_CHART_HEADING_CATEGORY_ADMIN','चार्ट प्रत्येक श्रेणी में छात्रों की संख्या दर्शाती है');
define('TI_HOME_CHART_HEADING_EXAM_ADMIN','पिछले 7 दिनों में छात्रों द्वारा उठाए गए परीक्षाओं का चित्रण');
define('TI_LABEL_T',' T:');
define('TI_LABEL_A',' A:');
//------DESBOARD PAGE------
define('TI_DESBOARD_ICON_DASHBOARD','डैशबोर्ड');//1--show all
define('TI_DESBOARD_ICON_CATEGORY','वर्ग');//2
define('TI_DESBOARD_ICON_SUBJECT','विषय');//3
define('TI_DESBOARD_ICON_SUB_CATEGORY','उप श्रेणी');//4
define('TI_DESBOARD_ICON_EXAM', 'अभ्यास परीक्षा');//5
define('TI_DESBOARD_ICON_STUDENT','छात्र');//6
define('TI_DESBOARD_ICON_VIEW_RESULT','परिणाम देखें');//7
define('TI_DESBOARD_ICON_LANGUAGES', 'भाषा');//8
define('TI_DESBOARD_ICON_PAYMENT_MODULES_PAYUMONEY', 'पेउमनी');//9
define('TI_DESBOARD_ICON_PAYMENT_MODULES_PAYPAL', 'पेपॉल');//10
define('TI_DESBOARD_ICON_WALLET_REFILL_STUDENT', 'छात्र वॉलेट रीफिल');//11
define('TI_DESBOARD_ICON_NOTICE', 'छात्र को सूचना');//12
define('TI_DESBOARD_ICON_NOTICETOADMIN', 'व्यवस्थापक सूचना');//13
define('TI_DESBOARD_ICON_VIEW_OBJECTIVE_RESULT','वस्तुनिष्ठ परिणाम');//7
define('TI_DESBOARD_ICON_VIEW_SUBJECTIVE_RESULT','व्यक्तिपरक परिणाम');//7
define('TI_DESBOARD_ICON_VIEW_PRACTICE_RESULT','अभ्यास रिजल्ट');//7




// ------LEFT MENU PAGE------
define('TI_LEFT_MENU_DASHBOARD','डैशबोर्ड');//1--show all
define('TI_LEFT_MENU_CATEGORY','वर्ग');//2
define('TI_LEFT_MENU_SUBJECT','विषय');//3
define('TI_LEFT_MENU_SUB_CATEGORY','उप श्रेणी');//4
define('TI_LEFT_MENU_EXAM', 'अभ्यास परीक्षा');//5
define('TI_LEFT_MENU_STUDENT','छात्र');//6
define('TI_LEFT_MENU_VIEW_RESULT', 'परिणाम देखें');//7
define('TI_LEFT_MENU_SETTINGS','सेटिंग्स');//8
define('TI_LEFT_MENU_LANGUAGES','भाषा');//8.1
define('TI_LEFT_MENU_PAYMENT_MODULES', 'वॉलेट रिफिल');//9
define('TI_LEFT_MENU_PAYMENT_MODULES_PAYUMONEY', 'पेउमनी');//9.1
define('TI_LEFT_MENU_PAYMENT_MODULES_PAYPAL', 'पेपॉल');//9.2
define('TI_LEFT_SUB_MENU_WALLET_REFILL_STUDENT', 'छात्र वॉलेट रीफिल');//9.3
define('TI_LEFT_MENU_NOTICE', 'नोटिस');//10
define('TI_LEFT_MENU_NOTICETOADMIN', 'व्यवस्थापक सूचना');//10.1
define('TI_LEFT_MENU_NOTICETOSTUDENT', 'छात्र को सूचना');//10.2
define('TI_LEFT_MENU_VIEW_RESULT_MAIN', 'मुख्य परीक्षा परिणाम');//7
define('TI_LEFT_MENU_VIEW_RESULT_PRATICE', 'अभ्यास परीक्षा परिणाम');//7

define('TI_LEFT_MENU_VIEW_RESULT_OBJECTIVE', 'वस्तुनिष्ठ प्रश्न');//7
define('TI_LEFT_MENU_VIEW_RESULT_SUBJECTIVE', 'व्यक्तिपरक प्रश्न');//7


//------MATATAG PAGE------
define('TI_MANAGE_MATATAG_TITLE','TI Online examination System: ');
//------MAIN HEADER PAGE--------
define('TI_MAIN_HEADER_ACCOUNT','लेखा');
define('TI_MAIN_HEADER_CENTER_PANEL','केंद्र पैनल');
define('TI_MAIN_HEADER_PROFILE','प्रोफाइल');
define('TI_MAIN_HEADER_LOGOUT','लॉग आउट करे');
define('TI_MAIN_HEADER_CHANGE_PASSWORD','पासवर्ड बदलें');
define('TI_MAIN_HEADER_WALLET_HISTORY','पासबुक');

//------STUDENT WALLET REFILL--------
define('TI_MAIN_HEADING_STUDENT_WALLET_REFILL','छात्र वॉलेट रीफिल को प्रबंधित करें');
define('TI_SUB_HEADING1_STUDENT_WALLET_REFILL','छात्र वॉलेट रीफिल');
define('TI_TABLE_HEADING_STUDENT_WALLET_REFILL_STUDENT_NAME','छात्र का नाम'); 
define('TI_TABLE_HEADING_STUDENT_WALLET_REFILL_ACCOUNTNO','खाता क्रमांक.'); 
define('TI_TABLE_HEADING_STUDENT_WALLET_REFILL_CENTER_NAME','केंद्र का नाम');
define('TI_TABLE_HEADING_STUDENT_WALLET_REFILL_AMOUNT','रकम');
define('TI_TABLE_HEADING_STUDENT_WALLET_BALANCE_AMOUNT','शेष राशि');
define('TI_BUTTON_STUDENT_WALLET_REFILL_ADDINWALLET','वॉलेट में जोड़ें');
define('TI_MESSAGE_STUDENT_WALLET_REFILL_SUCCESS_MESSAGE','वॉलेट सफलतापूर्वक भरी');
define('TI_MESSAGE_STUDENT_WALLET_REFILL_ERROR','कृपया कम से कम एक छात्र चुनें');
define('TI_LABEL_STUDENT_WALLET_REFILL_EXAM_NAME','<b>जमा राशि की आवश्यकता:&nbsp;</b>');
define('TI_MESSAGE_STUDENT_WALLET_REFILL_ERROR_1','कुल जमाराशि बड़ी है बटुआ शेष राशि से. कृपया बटुआ को रिफिल करे.');

//--------------Wallet History Page---------------------------

define('TI_MAIN_HEADING_WALLET_HISTORY','पासबुक');
define('TI_SUB_HEADING1_WALLET_HISTORY','लेन देन विवरण');
define('TI_TABLE_HEADING_WALLET_HISTORY_DATE','तारीख');
define('TI_TABLE_HEADING_WALLET_HISTORY_AMOUNT_IN','क्रेडिट');
define('TI_TABLE_HEADING_WALLET_HISTORY_AMOUNT_OUT','डेबिट');
define('TI_TABLE_HEADING_WALLET_HISTORY_NET_BALANCE','कुल शेष');
define('TI_TABLE_HEADING_WALLET_HISTORY_REMARK','टिप्पणी');
define('TI_TABLE_HEADING_WALLET_HISTORY_RESULT_HISTORY_MARKS','अंक');




//------CENTER PROFILE PAGE------
define('TI_MAIN_HEADING_CENTERPROFILE','प्रोफ़ाइल प्रबंधित करें');
define('TI_SUB_HEADING1_CENTERPROFILE','प्रोफाइल एडिट करें');
define('TI_LABEL_CENTERPROFILE_NAME_OF_INSTITUTION','संस्था का नाम');
define('TI_PLACEHOLDER_CENTERPROFILE_NAME_OF_INSTITUTION','संस्था का नाम');
define('TI_LABEL_CENTERPROFILE_ADDRESS','पता');
define('TI_PLACEHOLDER_CENTERPROFILE_ADDRESS','पता');
define('TI_LABEL_CENTERPROFILE_COUNTRY','देश');
define('TI_LABEL_CENTERPROFILE_COUNTRY_OPTION','कृपया देश का चयन करें');
define('TI_LABEL_CENTERPROFILE_COUNTY_STATE','क्षेत्र / राज्य');
define('TI_LABEL_CENTERPROFILE_COUNTY_STATE_OPTION','कृपया देश का पहला चयन करें');
define('TI_LABEL_CENTERPROFILE_EMAIL_ADDRES','ईमेल पता');
define('TI_PLACEHOLDER_CENTERPROFILE_EMAIL_ADDRES','ईमेल पता');
define('TI_LABEL_CENTERPROFILE_USERNAME','उपयोगकर्ता नाम');
define('TI_PLACEHOLDER_CENTERPROFILE_USERNAME','उपयोगकर्ता नाम');
define('TI_BUTTON_CENTERPROFILE_EDIT_PROFILE','प्रोफाइल एडिट करें');
define('TI_MESSAGE_CENTERPROFILE_ERROR',' त्रुटि प्रोफ़ाइल संपादित '. mysqli_error($con).'.');
define('TI_MESSAGE_CENTERPROFILE_SUCCESSFULLY','प्रोफ़ाइल सफलतापूर्वक संपादित की गई');


//------VIEW EXAM QUESTION------

define('TI_BUTTON_VIEW_EXAM_QUESTION_SECTION_ALL','सभी प्रश्न');
define('TI_MAIN_HEADING_VIEW_EXAM_QUESTION','परीक्षा देखें : ');
define('TI_SUB_HEADING1_VIEW_EXAM_QUESTION','परीक्षा विवरण');


//------Question Difficulty Lavel-------

define('TI_QUESTION_DIFFICULTY_LAVEL_EASY_QUESTION','आसान सवाल');
define('TI_QUESTION_DIFFICULTY_LAVEL_MEDIUM_QUESTION','मध्यम प्रश्न');
define('TI_QUESTION_DIFFICULTY_LAVEL_HARD_QUESTION','मुश्किल सवाल');
define('TI_QUESTION_LAVEL_TOTAL_QUESTIOIN','कुल प्रश्न');
define('TI_QUESTION_LAVEL_TOTAL_MARKS','कुल अंक');


//------PAGE MAIN RESUTLT--------
define('TI_MAIN_HEADING_MAIN_RESUTLT','परिणाम देखें');
define('TI_SUB_HEADING1_MAIN_RESUTLT','परिणाम देखें');
define('TI_LABEL_MAIN_RESUTLT_CATEGORY_NAME','वर्ग नाम');
define('TI_BUTTON_MAIN_RESUTLT_SEARCH_STUDENT','छात्र खोजें');
define('TI_DROPDOWN_MAIN_RESUTLT_SELECT_CATEGORY','श्रेणी का चयन करें');
define('TI_SUB_HEADING2_MAIN_RESUTLT','खोज परिणाम देखें');
define('TI_TABLE_HEADING_MAIN_RESUTLT_STUDENT_NAME','छात्र का नाम');
define('TI_TABLE_HEADING_MAIN_RESUTLT_CATEGORY_NAME','वर्ग नाम');
define('TI_TABLE_HEADING_MAIN_RESUTLT_CENTER_NAME','केंद्र का नाम');
define('TI_BUTTON_MAIN_RESUTLT_LIST_OF_ATTEMPEXAM','विषय परीक्षा परिणाम सूची');
define('TI_BUTTON_PRATICE_RESUTLT_LIST_OF_ATTEMPEXAM','अभ्यास परीक्षा परिणाम सूची');

define('TI_BUTTON_OBJECTIVE_RESUTLT_LIST_OF_ATTEMPEXAM','परिणाम सूची');
//------PAGE Practice RESUTLT--------
define('TI_MAIN_HEADING_PRACTICE_RESUTLT','अभ्यास परिणाम देखें');
define('TI_SUB_HEADING1_PRACTICE_RESUTLT','अभ्यास परिणाम देखें');


//--------------PRACTICE EXAM RESULT HISTORY PAGE---------------------------
define('TI_MAIN_HEADING_PRACTICE_EXAM_RESULT_HISTORY','प्रैक्टिस टेस्ट इतिहास');
define('TI_SUB_HEADING1_PRACTICE_EXAM_RESULT_HISTORY_HISTORY','प्रैक्टिस टेस्ट इतिहास');
define('TI_TABLE_HEADING_PRACTICE_EXAM_RESULT_HISTORY_EXAM_NAME','परीक्षा का नाम');
define('TI_TABLE_HEADING_PRACTICE_EXAM_RESULT_HISTORY_CATEGORY_NAME','श्रेणी नाम');
define('TI_TABLE_HEADING_PRACTICE_EXAM_RESULT_HISTORY_SUB_CATEGORY_NAME','उपश्रेणी नाम');
define('TI_TABLE_HEADING_PRACTICE_EXAM_RESULT_HISTORY_SUBJECT_NAME','विषय नाम');
define('TI_TABLE_HEADING_PRACTICE_EXAM_RESULT_HISTORY_TAKE_EXAM_DATE','परीक्षा देने कि तिथि');
define('TI_TABLE_HEADING_PRACTICE_EXAM_RESULT_HISTORY_MARKS','अंक');
define('TI_BUTTON_MAIN_PRACTICE_RESULT_HISTORY_VIEW_RESULT','परिणाम देखें');


//------STUDENT PROFILE PAGE------
define('TI_MAIN_HEADING_STUDENT_PROFILE','प्रोफ़ाइल प्रबंधित करें');
define('TI_SUB_HEADING1_STUDENT_PROFILE','प्रोफाइल एडिट करें');
define('TI_LABEL_STUDENT_PROFILE_STUDENT_FIRST_NAME','पहला नाम');
define('TI_LABEL_STUDENT_PROFILE_STUDENT_SECOND_NAME','दूसरा नाम (वैकल्पिक)');
define('TI_LABEL_STUDENT_PROFILE_STUDENT_SURNAME','उपनाम');
define('TI_LABEL_STUDENT_PROFILE_STUDENT_DATEOFBIRTH','जन्म की तारीख');
define('TI_LABEL_STUDENT_PROFILE_STUDENT_PHONENO','फोन नंबर,');
define('TI_LABEL_STUDENT_PROFILE_STUDENT_STREET','स्ट्रीट / स्थान');
define('TI_LABEL_STUDENT_PROFILE_STUDENT_COUNTRY','देश');
define('TI_LABEL_STUDENT_PROFILE_STUDENT_COUNTY_STATE','क्षेत्र / राज्य');
define('TI_LABEL_STUDENT_PROFILE_STUDENT_CITY_NAME','शहर का नाम');
define('TI_LABEL_STUDENT_PROFILE_STUDENT_CITY_BLOCK','Block');
define('TI_LABEL_STUDENT_PROFILE_STUDENT_NAME_OF_INSTITUTION','संस्था का नाम');
define('TI_LABEL_STUDENT_PROFILE_STUDENT_USER_NAME','User Name');
define('TI_DROPDOWN_STUDENT_PROFILE_STUDENT_COUNTRY','कृपया देश का चयन करें');
define('TI_DROPDOWN_STUDENT_PROFILE_STUDENT_STATE','कृपया क्षेत्र / राज्य का चयन करें');
define('TI_DROPDOWN_STUDENT_PROFILE_STUDENT_NAME_OF_INSTITUTION','कृपया संस्था का नाम चुनें');
define('TI_BUTTON_STUDENT_PROFILE_EDIT','प्रोफाइल एडिट करें');
define('TI_LABEL_STUDENT_PROFILE_STUDENT_PASSWORD','पासवर्ड');
define('TI_LABEL_STUDENT_PROFILE_STUDENT_STATUS','स्थिति');
define('TI_STUDENT_PROFILE_SUCCESSFULLY_MESSAGE','प्रोफ़ाइल सफलतापूर्वक संपादित की गई');
define('TI_STUDENT_PROFILE_MYSQL_ERROR',' त्रुटि प्रोफ़ाइल संपादित '. mysqli_error($con).'.');
define('TI_INFORMATION_STUDENT_PROFILE_STATUS_ACTIVE','सक्रिय');
define('TI_INFORMATION_STUDENT_PROFILE_STATUS_DEACTIVE','निष्क्रिय');
define('TI_DROPDOWN_STUDENT_REGISTRATION_SELECT_COUNTRY','देश का पहला चयन करें');


//------PAGE  RESUTLT LIST--------
define('TI_MAIN_HEADING_RESUTLT_LIST','मुख्य परीक्षा परिणाम सूची के लिए ');
define('TI_SUB_HEADING1_RESUTLT_LIST','मुख्य परीक्षा परिणाम इतिहास');
define('TI_TABLE_HEADING_MAIN_EXAM_RESULT_HISTORY_EXAM_NAME','परीक्षा का नाम');
define('TI_TABLE_HEADING_MAIN_EXAM_RESULT_HISTORY_CATEGORY_NAME','वर्ग नाम');
define('TI_TABLE_HEADING_MAIN_EXAM_RESULT_HISTORY_SUB_CATEGORY_NAME','उपश्रेणी नाम');
define('TI_TABLE_HEADING_MAIN_EXAM_RESULT_HISTORY_SUBJECT_NAME','विषय नाम');
define('TI_TABLE_HEADING_MAIN_EXAM_RESULT_HISTORY_TAKE_EXAM_DATE','परीक्षा देने का दिनाक
');
define('TI_TABLE_HEADING_MAIN_EXAM_RESULT_HISTORY_MARKS','अंक');
define('TI_BUTTON_MAIN_EXAM_RESULT_HISTORY_VIEW_RESULT','परिणाम देखें');
define('TI_BUTTON_MAIN_EXAM_RESULT_HISTORY_CERTIFICATE','प्रमाणपत्र');
define('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_EXAM_NAME','परीक्षा का नाम');
define('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_SUBJECT','विषय');
define('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_TOTAL_QUESTIOIN','कुल प्रश्न');

define('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_MARKS','अंक');
define('TI_BUTTON_MAIN_EXAM_RESULT_HISTORY_VIEW_BUTTON','देखे');


define('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_TOTAL_MARKS','कुल अंक');
define('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_USER_SCORE','कुल प्राप्तांक');
define('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_PASSING_SCORE',' न्यूनतम अहर्ता');
define('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_NEGATIVE_MARKS','नकारात्मक अंक');
define('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_CORRECT_ANSWER','सही उत्तर');
define('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_WRONG_ANSWER','गलत उत्तर');
define('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_NOT_ATTEMPTED','प्रयास नहीं किया');
define('TI_BUTTON_HISTORY_MAIN_RESULT_PRINT','छाप');
define('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_STATUS','स्थिति');
define('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_NOT_ANSWER','उत्तर नही दिया');



//--------------Main Exam result Page---------------------------

define('TI_MAIN_HEADING_MAIN_EXAM_RESULT', ' परिणाम: ');
define('TI_SUB_HEADING1_MAIN_EXAM_RESULT_INFORMATION','संक्षिप्त');
define('TI_SUB_HEADING2_MAIN_EXAM_RESULT_INFORMATION','विस्तृत');
define('TI_TABLE_QUESTION_CHOICES_YOUR_ANSWER','<strong>आपका उत्तर</strong>');

//------PAYUMONEY WALLET------
define('TI_MAIN_HEADING_PAYUMONEY','केंद्र वॉलेट रिफिल (PayUmoney)');
define('TI_SUB_HEADING1_PAYUMONEY','केंद्र वॉलेट रिफिल (PayUmoney)');
define('TI_LABEL_PAYUMONEY_DEPOSITE_AMOUNT_IN_WALLET','वॉलेट में जमा राशि');
define('TI_PLACEHOLDER_PAYUMONEY_DEPOSITE_AMOUNT_IN_WALLET','रकम');
define('TI_BUTTON_PAYUMONEY_DEPOSITE_AMOUNT','जमा राशि');
define('TI_SUB_HEADING2_PAYUMONEY','वॉलेट रिफिल पुष्टिकरण');
define('TI_LABEL_PAYUMONEY_DEPOSITE_SUREWALLETWITH','ज़रूर आप वॉलेट को रेफ्फिल करना चाहते है इतेने से');
define('TI_BUTTON_PAYUMONEY_SURE','ज़रूर');
define('TI_MESSAGE_PAYUMONEY_SUCCESSFULLY','वॉलेट सफलता पूर्वक भरा गया');
define('TI_MAIN_HEADING_PAYUMONEY_FAILURE','वॉलेट भरना असफल हुआ');
define('TI_SUB_HEADING1_PAYUMONEY_FAILURE','असफलता का कारण');
define('TI_MAIN_HEADING_PAYUMONEY_SUCCESS','वॉलेट सफलता पूर्वक भरा गया');
define('TI_SUB_HEADING1_PAYUMONEY_SUCCESS','वॉलेट रिफिल सूचना');
define('TI_MESSAGE_PAYUMONEY_SUCCESS','वॉलेट सफलता पूर्वक भरा गया');
define('TI_MESSAGE_PAYUMONEY_SORRY','माफ़ कीजिये!!');

//------PAYPAL WALLET------
define('TI_MAIN_HEADING_PAYPAL','केंद्र का बटुआ भरना(पे पॉल)');
define('TI_SUB_HEADING1_PAYPAL','केंद्र वॉलेट रीफिल');
define('TI_LABEL_PAYPAL_DEPOSITE_AMOUNT_IN_WALLET','वॉलेट में जमा राशि');
define('TI_PLACEHOLDER_PAYPAL_DEPOSITE_AMOUNT_IN_WALLET','रकम');
define('TI_BUTTON_PAYPAL_DEPOSITE_AMOUNT','जमा राशि');
define('TI_SUB_HEADING2_PAYPAL','वॉलेट रिफिल पुष्टिकरण');
define('TI_LABEL_PAYPAL_DEPOSITE_SUREWALLETWITH','ज़रूर, आप वॉलेट के साथ फिर से भरना चाहते हैं');
define('TI_BUTTON_PAYPAL_SURE','ज़रूर');
define('TI_MESSAGE_PAYPAL_SUCCESSFULLY','वॉलेट सफलता पूर्वक भरा गया');
define('TI_MAIN_HEADING_PAYPAL_FAILURE','वॉलेट भरना असफल हुआ');
define('TI_SUB_HEADING1_PAYPAL_FAILURE','असफलता का कारण');
define('TI_MAIN_HEADING_PAYPAL_SUCCESS','वॉलेट सफलता पूर्वक भरा गया');
define('TI_SUB_HEADING1_PAYPAL_SUCCESS','वॉलेट रिफिल सूचना');
define('TI_MESSAGE_PAYPAL_SUCCESS','लेनदेन सफल');

//------CHART-------
define('TI_CHART_HEADING_CATEGORY_ADMIN','चार्ट प्रत्येक श्रेणी में छात्रों की संख्या और परीक्षा दर्शाती है');
define('TI_CHART_HEADING_SUBJECT_QUESTION_ADMIN','एक विशेष विषय में प्रश्नों की संख्या को दर्शाती चार्ट');
define('TI_CHART_HEADING_NUMBER_OF_EXAM','चार्ट में छात्रों की संख्या दर्शाती है जिन्होंने परीक्षा दी है');
define('TI_CHART_HEADING_CATEGORY_STUDENT_EXAM','छात्रों और एक श्रेणी में परीक्षा');
define('TI_CHART_HEADING_QUESTION_IN_SUBJECT','किसी विषय में प्रश्न');
define('TI_CHART_HEADING_STUDENT_GIVEN_EXAM','परीक्षा लेने वाले छात्रों की संख्या');

//------Student Mail------

define('TI_CENTER_REGISTRATION_MAIL_MYSQL_ERROR',' पंजीकरण सफलतापूर्वक है लेकिन मेल भेजने मे असमर्थ है '. mysqli_error($con).'.');
define('TI_CENTER_REGISTRATION_MAIL_CONFIRM','<strong> बधाई </ strong> आपका खाता बना दिया गया है, कृपया खाते को सक्रिय करने के लिए अपना मेल (इनबॉक्स या स्पैम) की जांच करें। <br/> यदि आप मेल नहीं प्राप्त करते हैं तो कृपया नीचे दिए गए बटन पर क्लिक करें, फिर से भेजें मेल। ') ;
define('TI_CENTER_REGISTRATION_BUTTON_RESEND','मेल फिर से भेजें');
define('TI_CENTER_REGISTRATION_MAIL_SEND_SUCCESS','मेल भेज दिया गया है क्रपया आप मेल कि जांच करें');
define('TI_CENTER_REGISTRATION_MAIL_RESEND_ERROR',' मेल नहीं भेजा जा सका '. mysqli_error($con).'.');
define('TI_CENTER_REGISTRATION_ACCOUNT_ACTIV','खाता सक्रिय है');
define('TI_CENTER_REGISTRATION_ACCOUNT_ALLREADY_ACTIVE','खाता पहले से सक्रिय है');
define('TI_CENTER_REGISTRATION_BUTTON_LOGIN','लॉग इन करें');
define('TI_CENTER_REGISTRATION_ACCOUNT_ACTIVE_SUCCESSFULLY','<strong> बधाई </ strong> आपका खाता सफलतापूर्वक सक्रिय है, कृपया लॉगिन करें') ;
define('TI_STUDENT_REGISTRATION_ACCOUNT_ALLREADY_ACTIVE','खाता पहले से सक्रिय है');


//--------------Main Exam result History Detail View Page---------------------------

define('TI_MAIN_HEADING_OBJECTIVE_EXAM_RESULT_HISTORY','वस्तुनिष्ठ परीक्षा इतिहास');
define('TI_SUB_HEADING1_OBJECTIVE_EXAM_RESULT_HISTORY_HISTORY','वस्तुनिष्ठ परीक्षा ');
define('TI_MAIN_HEADING_OBJECTIVE_EXAM_RESULT_HISTORY_DETAIL_VIEW','देखें वस्तुनिष्ठ परीक्षा इतिहास');
define('TI_SUB_HEADING1_OBJECTIVE_EXAM_RESULT_HISTORY_HISTORY_DETAIL_VIEW','वस्तुनिष्ठ परीक्षा : ');
define('TI_TABLE_HEADING_OBJECTIVE_EXAM_RESULT_HISTORY_EXAM_NAME','परीक्षा का नाम');
define('TI_TABLE_HEADING_OBJECTIVE_EXAM_RESULT_HISTORY_NO_OF_ATTEMPS','प्रयास की संख्या');
define('TI_TABLE_HEADING_OBJECTIVE_EXAM_RESULT_HISTORY_MARKS','अंक');
define('TI_TABLE_HEADING_OBJECTIVE_EXAM_RESULT_HISTORY_AVERAGE','औसत');
define('TI_TABLE_HEADING_OBJECTIVE_EXAM_RESULT_HISTORY_STAND_DEVIATION','मानक विचलन');
define('TI_TABLE_HEADING_OBJECTIVE_EXAM_RESULT_HISTORY_Z_SCORE','जेड स्कोर');
define('TI_TABLE_HEADING_OBJECTIVE_EXAM_RESULT_HISTORY_STANSTANDARDISED_SCORE','मानकीकृत  प्राप्तांक');
define('TI_TABLE_HEADING_OBJECTIVE_EXAM_RESULT_HISTORY_EXAM_ATTEMPTED_DATE','परीक्षा की तिथि ');
define('TI_TABLE_HEADING_OBJECTIVE_EXAM_RESULT_HISTORY_TOPIC','विषय');
define('TI_TABLE_HEADING_OBJECTIVE_EXAM_RESULT_HISTORY_NO_OF_QUESTION','प्रश्न की संख्या');
define('TI_MAIN_HEADING_OBJECTIVE_EXAM_RESULT_HISTORY_GRAPH_STANSTANDARDISED_SCORE','मानकीकृत  प्राप्तांक ग्राफ़');
define('TI_MAIN_HEADING_OBJECTIVE_EXAM_RESULT_HISTORY_GRAPH_MARKS_PERCENTAGE','अंक प्रतिशत में ');
define('TI_MAIN_HEADING_OBJECTIVE_EXAM_VIEW_RESULT', 'देखें वस्तुनिष्ठ परीक्षा का परिणाम: ');
define('TI_TABLE_HEADING_OBJECTIVE_EXAM_RESULT_HISTORY_TOTAL','कुल');
define('TI_TABLE_FOOTER_HEADING_HISTORY_MAIN_RESULT_TOTAL_CORRECT_MARKS','कुल सही अंक');
define('TI_TABLE_FOOTER_HEADING_HISTORY_MAIN_RESULT_TOTAL_NEGATIVE_MARKS','कुल नकारात्मक  अंक');
define('TI_TABLE_HEADING_OBJECTIVE_EXAM_RESULT_HISTORY_EXAM_NEGATIVE_MARKS_STATUS','ऋणात्मक अंक');
define('TI_OBJECTIVE_EXAM_RESULT_HISTORY_DETAILS_HISTORY_MARKS','अंक'   );
define('TI_MAIN_HEADING_MAIN_SUBJECTIVE_RESUTLT','व्यक्तिपरक रिजल्ट देखें');
define('TI_SUB_HEADING1_MAIN_SUBJECTIVE_RESUTLT','व्यक्तिपरक रिजल्ट देखें');
define('TI_BUTTON_SUBJECTIVE_RESUTLT_LIST_OF_ATTEMPEXAM','परिणाम सूची');









//--------------SUBJECTIVE Exam result History Detail View Page---------------------------
define('TI_MAIN_HEADING_SUBJECTIVE_EXAM_RESULT_HISTORY','व्यक्तिपरक टेस्ट इतिहास   ');
define('TI_SUB_HEADING1_SUBJECTIVE_EXAM_RESULT_HISTORY_HISTORY','व्यक्तिपरक परीक्षा ');
define('TI_MAIN_HEADING_MAIN_EXAM_RESULT_HISTORY','व्यक्तिपरक टेस्ट इतिहास   ');
define('TI_SUB_HEADING1_MAIN_EXAM_RESULT_HISTORY_HISTORY','व्यक्तिपरक टेस्ट इतिहास   ');
define('TI_BUTTON_MAIN_EXAM_RESULT_HISTORY_VIEW','देखे');
define('TI_TABLE_HEADING_VIEWQUESTION_CORRECT_ANSWER','सही उत्तर');
define('TI_TABLE_HEADING_SUBJECTIVE_MAX_MARKS','अधिकतम अंक');
define('TI_TABLE_HEADING_SUBJECTIVE_MARKS','अंक');
define('TI_BUTTON_MAIN_EXAM_RESULT_HISTORY_RESULT_AWAITED','परिणाम की प्रतीक्षा है');
define('TI_MAIN_HEADING_SUBJECTIVE_EXAM_RESULT_HISTORY_DETAIL_VIEW','व्यक्तिपरक परीक्षा का इतिहास देखें');
define('TI_SUB_HEADING1_SUBJECTIVE_EXAM_RESULT_HISTORY_HISTORY_DETAIL_VIEW','व्यक्तिपरक परीक्षा : ');
define('TI_TABLE_HEADING_SUBJECTIVE_EXAM_RESULT_HISTORY_EXAM_NAME','परीक्षा का नाम');
define('TI_TABLE_HEADING_SUBJECTIVE_EXAM_RESULT_HISTORY_NO_OF_ATTEMPS','प्रयास की संख्या');
define('TI_TABLE_HEADING_SUBJECTIVE_EXAM_RESULT_HISTORY_MARKS','अंक');
define('TI_TABLE_HEADING_SUBJECTIVE_EXAM_RESULT_HISTORY_AVERAGE','औसत');
define('TI_TABLE_HEADING_SUBJECTIVE_EXAM_RESULT_HISTORY_STAND_DEVIATION','Stand Deviation');
define('TI_TABLE_HEADING_SUBJECTIVE_EXAM_RESULT_HISTORY_Z_SCORE','जेड स्कोर');
define('TI_TABLE_HEADING_SUBJECTIVE_EXAM_RESULT_HISTORY_STANSTANDARDISED_SCORE','Stanstandardised Score');
define('TI_TABLE_HEADING_SUBJECTIVE_EXAM_RESULT_HISTORY_EXAM_ATTEMPTED_DATE','Exam Attempted Date');
define('TI_TABLE_HEADING_SUBJECTIVE_EXAM_RESULT_HISTORY_TOPIC','विषय');
define('TI_TABLE_HEADING_SUBJECTIVE_EXAM_RESULT_HISTORY_NO_OF_QUESTION','प्रश्न की संख्या');
define('TI_MAIN_HEADING_SUBJECTIVE_EXAM_VIEW_RESULT', 'व्यक्तिपरक  परीक्षा परिणाम देखें
: ');
define('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_USER_RANK','श्रेणी');
define('TI_TABLE_HEADING_SUBJECTIVE_REMARKS','टिप्पणियों');
define('TI_TABLE_HEADING_SUBJECT_MARKS','कुल अंक');
define('TI_TABLE_HEADING_SUBJECT_VIEW_QUESTION','प्रश्न देखें');
define('TI_BUTTON_MAIN_OBJECTIVE_EXAM_RESUTLT_LIST_OF_ATTEMPEXAM','वस्तुनिष्ठ प्रश्न परीक्षा परिणाम सूची');
define('TI_LABEL_CENTER_CENTER_NAME_2','नाम');
define('TI_PLACEHOLDER_CENTERPROFILE_NAME_2','नाम');
define('TI_LABEL_CENTER_CENTER_LOGO_ADD','प्रतीक चिन्ह');
define('TI_LABEL_CENTER_CENTER_AVATAR','अवतार');
define('TI_INFORMATION_CENTER_AVATAR_LOGO','<span style="color:#ff0000;font-weitht:bold">नोट! </ Span> लोगो का आकार अधिकतम 200px * 200px');
define('TI_MAIN_HEADING_FORGOT_PASSWORD','पासवर्ड भूल गए');
define('TI_MAIN_FORGOT_PASSWORD_SIGN_LINK','साइन इन करें?');
define('TI_MAIN_FORGOT_PASSWORD_RESET_BUTTON','पासवर्ड रीसेट लिंक भेजें');
define('TI_MAIN_FORGOT_PASSWORD_SUBMIT_BUTTON','प्रस्तुत');

###BOOK####

define('TI_MAIN_HEADING_EBOOK','Manage E-book');
define('TI_SUB_HEADING1_EBOOK','E-book Shelf');
define('TI_LEFT_MENU_E_BOOKS','E Books');//16-9
?>