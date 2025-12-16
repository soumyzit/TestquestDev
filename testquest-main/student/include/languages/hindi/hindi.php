<?php
#########################
#						#
#  Hindi Language		#
#						#
#########################
//------ Wallet Balance-------
define('TI_WALLET_BALANCE_LABEL_WALLET_BALANCE','बटुआ बैलेंस:&nbsp;');

//------Registration-------
define('TI_REGISTRATION_LABEL_NAME_OF_INSTITUTION','संस्था का नाम');
define('TI_REGISTRATION_LABEL_CURRICULUM','पाठ्यचर्या');
define('TI_REGISTRATION_LABEL_LEVEL','स्तर');
define('TI_REGISTRATION_LABEL_ESTABLISHMENT','स्थापना वर्ष');
define('TI_REGISTRATION_LABEL_COUNTRY','देश');
define('TI_REGISTRATION_LABEL_COUNTY_STATE','क्षेत्र / राज्य');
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
define('TI_SUB_HEADING1_REGISTRATION','छात्र पंजीकरण');
define('TI_DROPDOWN_REGISTRATION_CENTER_NAME','कृपया केंद्र का नाम चुनें');
define('TI_REGISTRATION_LABEL_COUNTRY_OPTION','कृपया देश का चयन करें');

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

define('TI_MAIN_HEADING_FORGOT_PASSWORD','पासवर्ड भूल गए');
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

define('TI_POPUP_TAKE_EXAM','आपने पहले ही परीक्षा ली है.');
define('TI_POPUP_TAKE_EXAM_AFTER_DAYS','आप इस परीक्षा को बाद मे लेने में सक्षम होंगे | ');
define('TI_EXAM_ERROR_DAY',' दिन बाद इस');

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
define('TI_LABEL_SUBJECT_SUBJECT_NAME','विषय नाम');
define('TI_BUTTON_SUBJECT_ADD_SUBJECT','विषय जोड़ें');
define('TI_BUTTON_SUBJECT_EDIT_SUBJECT','विषय संपादित करें');
define('TI_MESSAGE_SUBJECT_ERROR_ALLREADY_EXITS','पहले से ही मौजूद है');
define('TI_MESSAGE_SUBJECT_SUCCESSFULLY','विषय सफलतापूर्वक जोड़ा गया।');
define('TI_MESSAGE_SUBJECT_ERROR',' त्रुटि विषय जोड़ना '. mysqli_error($con).'.');
define('TI_MESSAGE_POPUP_SUBJECT_DELETE','क्या आप वाकई इस विषय को हटाना चाहते हैं?');
define('TI_MESSAGE_SUBJECT_SUCCESSFULLY_EDIT','विषय सफलतापूर्वक संपादित');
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
define('TI_TABLE_HEADING_VIEWQUESTION_NO','क्रमांक'); 
define('TI_TABLE_HEADING_VIEWQUESTION_QUESTION','प्रश्न');
define('TI_TABLE_HEADING_VIEWQUESTION_SUB_OPTION','विकल्प');
define('TI_TABLE_HEADING_VIEWQUESTION_PARAGRAPH','अनुच्छेद');
define('TI_TABLE_QUESTION_CHOICES_NO','<strong>क्रमांक</strong>');
define('TI_TABLE_QUESTION_CHOICES_CORRECT','<strong>सही उत्तर</strong>');
define('TI_TABLE_QUESTION_CHOICES_CHOICES','<strong>विकल्प</strong>');
define('TI_TABLE_QUESTION_CHOICES_YOUR_ANSWER','<strong>छात्र का उत्तर</strong>');
define('TI_MESSAGE_POPUP_VIEWQUESTION_DELETE','क्या आप वाकई इस सवाल को हटाना चाहते हैं?');
define('TI_LABEL_VIEWQUESTION_QUESTION','प्रश्न');
define('TI_LABEL_VIEWQUESTION_ANSWER_TYPE','उत्तर प्रकार');
define('TI_DROPDOWN_VIEWQUESTION_QUESTION_SELECT_ANSWER_TYPE','उत्तर प्रकार का चयन करें');
define('TI_DROPDOWN_VIEWQUESTION_SINGLE_SELECTION','एकल चयन');
define('TI_DROPDOWN_VIEWQUESTION_MULTIPLE_SELECTION','एकाधिक चयन');
define('TI_DROPDOWN_VIEWQUESTION_TRUEFALSE_SELECTION','सही / गलत का चयन');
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
define('TI_MESSAGE_VIEWQUESTION_SUCCESSFULLY','प्रश्न सफलतापूर्वक संपादित.');
define('TI_MESSAGE_VIEWQUESTION_SUCCESSFULLY_ADD','प्रश्न सफलतापूर्वक जोड़ा गया');
define('TI_DROPDOWN_VIEWQUESTION_SELECT_SUBJECT','विषय चुनें');
define('TI_LABEL_VIEWQUESTION_SUBJECT_NAME','विषय नाम');
define('TI_PLACEHOLDER_VIEWQUESTION_SETMARKS','अंक लिखे');
define('TI_PLACEHOLDER_VIEWQUESTION_WRITE_QUESTION','सवाल लिखो');
define('TI_PLACEHOLDER_VIEWQUESTION_HINT','संकेत लिखें');
define('TI_PLACEHOLDER_VIEWQUESTION_EXPLANATION','स्पष्टीकरण लिखें');
define('TI_LABEL_QUESTION_MARKS','अंक');
define('TI_LABEL_VIEWQUESTION_TOTAL_OPTIONS','कुल विकल्प');
define('TI_LABEL_VIEWQUESTION_TOTAL_QUESTIONS','कुल सवाल');
define('TI_DROPDOWN_VIEWQUESTION_TOTAL_OPTIONS','कृपया कुल विकल्प चुनें');
define('TI_DROPDOWN_VIEWQUESTION_TOTAL_QUESTIONS','कृपया कुल प्रश्न का चयन करें');
define('TI_LABEL_VIEWQUESTION_OPTION','विकल्प');
define('TI_PLACEHOLDER_VIEWQUESTION_OPTION','विकल्प');
define('TI_PLACEHOLDER_VIEWQUESTION_ANSWER','उत्तर');
define('TI_DROPDOWN_VIEWQUESTION_ANSWER_TYPE','कृपया उत्तर प्रकार का चयन करें');
define('TI_DROPDOWN_SINGLE_SELECTION_RADIO_BUTTON_TYPE','एकल चयन (रेडियो बटन प्रकार)');
define('TI_DROPDOWN_MULTI_SELECTION_CHECK_BOX_BUTTON_TYPE','मल्टी चयन (चेक बॉक्स बटन प्रकार)');
define('TI_QUESTION_EDIT_MESSAGE','प्रश्न सफलतापूर्वक संपादित.');
define('TI_QUESTION_EDIT_MYSQL_ERROR',' प्रश्न को संपादित करने में त्रुटी है
 '. mysqli_error($con).'.');
define('TI_QUESTION_ADD_MESSAGE','प्रश्न सफलतापूर्वक जोड़ा गया.');
define('TI_QUESTION_ADD_MYSQL_ERROR',' प्रश्न को जोड़ने में त्रुटी है
 '. mysqli_error($con).'.');

//------EXAM PAGE------
define('TIMESSAGE_EXAM_NOTICE_EXAM_FREE','if exam is free then Put zero(Like:0.00)');
define('TI_LABEL_EXAM_AVAILABLE_QUESTIONS','Available questions:&nbsp;');
define('TI_LABEL_EXAM_QUESTIONSTOBESHOWN','&nbsp;&nbsp;&nbsp;&nbsp;Questions to be shown in exam');
define('TI_INFORMATION_EXAM_NOSUBJECTCHOOSE','इस उपश्रेणी में कोई विषय नहीं है');
define('TI_MAIN_HEADING_EXAM','परीक्षा का प्रबंधन करें');
define('TI_SUB_HEADING1_EXAM','परीक्षा सूची');
define('TI_SUB_HEADING2_EXAM','परीक्षा जोड़ें');
define('TI_SUB_HEADING3_EXAM','परीक्षा संपादित करें');
define('TI_TABLE_HEADING_EXAM_CATEGORY_NAME','श्रेणी नाम'); 
define('TI_TABLE_HEADING_EXAM_SUBCATEGORY_NAME','उपश्रेणी नाम'); 
define('TI_TABLE_HEADING_EXAM_SUBJECT_NAME','विषय नाम'); 
define('TI_TABLE_HEADING_EXAM_EXAM_NAME','परीक्षा का नाम'); 
define('TI_TABLE_HEADING_EXAM_DATE','परीक्षा तिथि');
define('TI_TABLE_HEADING_EXAM_FEE','परीक्षा शुल्क');
define('TI_INFORMATION_EXAM_FEE_EXAM','फ्री');
define('TI_LABEL_EXAM_CATEGORY_NAME','श्रेणी नाम');
define('TI_DROPDOWN_EXAM_CATEGORY_NAME','कृपया श्रेणी का नाम चुनें');
define('TI_LABEL_EXAM_SUB_CATEGORY_NAME','उपश्रेणी नाम');
define('TI_LABEL_EXAM_EXAM_FEE','परीक्षा शुल्क');
define('TI_LABEL_EXAM_SUBJECT_NAME','विषय नाम');
define('TI_DROPDOWN_EXAM_SELECT_CATEGORY_FIRST','श्रेणी का नाम पहले चुनें');
define('TI_DROPDOWN_EXAM_SELECT_SUB_CATEGORY_FIRST','पहले उपश्रेणी नाम का चयन करें');
define('TI_LABEL_EXAM_EXAMNAME','परीक्षा का नाम');
define('TI_LABEL_EXAM_EXAM_DATE_FROM','परीक्षा तिथि');
define('TI_LABEL_EXAM_EXAM_DURATION','परीक्षा अवधि (मिनट में)');
define('TI_LABEL_EXAM_PASSING_PERCENTAGE','पासिंग प्रतिशत (% में)');
define('TI_LABEL_EXAM_RE_EXAM_DAY','दोबारा परीक्षा देने का दिन');
define('TI_LABEL_EXAM_NEGATIVE_MARKING','नकारात्मक चिह्नित');
define('TI_LABEL_EXAM_NEGATIVE_MARKS','नकारात्मक अंक');
define('TI_LABEL_EXAM_LATE_TIME_REDUCTION','यदि देर से प्रवेश करते हैं तो समय में कमी की अनुमति दें');
define('TI_LABEL_EXAM_TERMS_CONDITION','नियम व शर्त');
define('TI_LABEL_EXAM_RESULT_ONMAIL',' मेल पर परिणाम');
define('TI_BUTTON_EXAM_CREATE_EXAM','परीक्षा बनाएँ');
define('TI_MESSAGE_POPUP_EXAM_DELETE','क्या आप वाकई इस परीक्षा को हटाना चाहते हैं?');
define('TI_MESSAGE_EXAM_EXAM_ERROR_ALLREADY_EXIT','परीक्षा पहले से मौजूद है'); 
define('TI_MESSAGE_EXAM_SUCCESSFULLY','परीक्षा सफलतापूर्वक जोड़ दी गई है.');
define('TI_MESSAGE_EXAM_ERROR',' परीक्षा जोड़ने में त्रुटि.'. mysqli_error($con).'.');
define('TI_LABEL_EXAM_STUDENT_CENTER','केंद्र का नाम');
define('TI_DROPDOWN_EXAM_CENTER_NAME','कृपया केंद्र का नाम चुनें');
define('TI_BUTTON_EXAM_CREATE_EXAM_EDIT','परीक्षा संपादित करें');
define('TI_MESSAGE_EXAM_EDIT_SUCCESS_MESSAGE','परीक्षा सफलतापूर्वक संपादित की जाती है.');
define('TI_INFORMATION_EXAM_RE_EXAM_DAY_NOTICE','  <b>यदि आप परीक्षा देते हैं तो फिर से दिनों के बाद परीक्षा दें</b>');
define('TI_DROPDOWN_EXAM_SELECT_SUB_CATEGORY','उपश्रेणी नाम का चयन करें');
define('TI_PLACEHOLDER_EXAM_EXAM_FEE','परीक्षा शुल्क');
define('TI_PLACEHOLDER_EXAM_EXAMNAME','परीक्षा का नाम');
define('TI_PLACEHOLDER_EXAM_EXAM_DATE_FROM','परीक्षा तिथि एमएम / डीडी / वाई वाई वाई वाई');
define('TI_PLACEHOLDER_EXAM_EXAM_DURATION','परीक्षा अवधि (मिनट में)');
define('TI_PLACEHOLDER_EXAM_PASSING_PERCENTAGE','पासिंग प्रतिशत (% में)');
define('TI_PLACEHOLDER_EXAM_RE_EXAM_DAY','दोबारा परीक्षा देने का दिन');
define('TI_PLACEHOLDER_EXAM_NEGATIVE_MARKS','नकारात्मक अंक');
define('TI_PLACEHOLDER_EXAM_TERMS_CONDITION','नियम व शर्त');
define('TI_PLACEHOLDER_EXAM_QUESTIONSTOBESHOWN','प्रश्नों को परीक्षा में दिखाया जाएगा');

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
define('TI_MESSAGE_CENTER_SUCCESSFULLY',' केंद्र सफलतापूर्वक जोड़ा गया है.');
define('TI_MESSAGE_CENTER_ERROR',' केंद्र को जोड़ने में त्रुटी
 '. mysqli_error($con).'.');
define('TI_PLACEHOLDER_CENTER_CENTER_NAME','केंद्र का नाम');
define('TI_PLACEHOLDER_CENTER_CENTER_ADDRESS','केंद्र पता');
define('TI_PLACEHOLDER_CENTER_CENTER_EMAIL_ADDRESS','ईमेल पता'); 
define('TI_PLACEHOLDER_CENTER_USERNAME','उपयोगकर्ता नाम'); 
define('TI_PLACEHOLDER_CENTER_PASSWORD','पासवर्ड'); 
define('TI_MESSAGE_CENTER_SUCCESSFULLY_EDIT','केंद्र सफलतापूर्वक संपादित');
define('TI_LABEL_CENTER_ABOUT_US','हमारे बारे में');
define('TI_LABEL_CENTER_CENTER_PHONE','केंद्र फोन नंबर');
define('TI_LABEL_CENTER_CENTER_LOGO','केंद्र लोगो');
define('TI_POPUP_HEADING_CENTER_CENTER_PROFILE','केंद्र_प्रोफ़ाइल');
define('TI_LABEL_CENTER_SUBJECT_CENTER','विषय नाम');
define('TI_DROPDOWN_CENTER_SUBJECT_NAME','कृपया विषय का नाम चुनें');

//------STUDENT PAGE------
define('TI_MAIN_HEADING_STUDENT','छात्र को प्रबंधित करें');
define('TI_SUB_HEADING1_STUDENT','छात्र सूची');
define('TI_SUB_HEADING2_STUDENT','छात्र जोड़ें');
define('TI_SUB_HEADING3_STUDENT','छात्र को संपादित करें');
define('TI_TABLE_HEADING_CATEGORY_NAME','श्रेणी नाम');
define('TI_TABLE_HEADING_STUDENT_CENTER_NAME','केंद्र का नाम');
define('TI_TABLE_HEADING_STUDENT_NAME','Student Name');
define('TI_LABEL_STUDENT_CATEGORY_CATEGORY_NAME','श्रेणी नाम');
define('TI_DROPDOWN_STUDENT_SELECT_CATEGORY','श्रेणी का चयन करें');
define('TI_LABEL_STUDENT_STUDENT_CENTER','केंद्र का नाम');
define('TI_DROPDOWN_STUDENT_SELECT_CENTER','केंद्र का चयन करें');
define('TI_LABEL_STUDENT_STUDENT_NAME','छात्र का नाम');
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
define('TI_PLACEHOLDER_STUDENT_DOB','जन्म की तारीख');
define('TI_PLACEHOLDER_STUDENT_ADDRESS','पता');
define('TI_PLACEHOLDER_STUDENT_PHONE','फोन नंबर');
define('TI_PLACEHOLDER_STUDENT_EMAIL','ईमेल पता');
define('TI_PLACEHOLDER_STUDENT_USER_NAME','उपयोगकर्ता नाम');
define('TI_PLACEHOLDER_STUDENT_PASSWORD','पासवर्ड');
define('TI_MESSAGE_STUDENT_ERROR_ALLREADY_EXIT','ईमेल पहले से मौजूद है');
define('TI_MESSAGE_STUDENT_SUCCESSFULLY','छात्र सफलतापूर्वक जोड़ा.');
define('TI_MESSAGE_STUDENT_SUCCESSFULLY_EDIT','छात्र सफलतापूर्वक संपादित.');
define('TI_MESSAGE_STUDENT_ERROR',' छात्र को जोड़ने में त्रुटी '. mysqli_error($con).'.');
define('TI_POPUP_HEADING_STUDENT_STUDENT_PROFILE','छात्र_प्रोफाइल');
define('TI_LABEL_STUDENT_STUDENT_IMAGE','अवतार');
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
define('TI_MESSAGE_CHANGEPASSWORD_ERROR_CONFIRM_PASSWORD_EMPTY','पासवर्ड की पुष्टि करें रिक्त है');
define('TI_MESSAGE_CHANGEPASSWORD_ERROR_PASSWORD_MATCH','पासवर्ड पुष्टिकरण विफल हुआ नया पासवर्ड और पासवर्ड की पुष्टि करें समान होना चाहिए');
define('TI_MESSAGE_CHANGEPASSWORD_SUCCESSFULLY','पासवर्ड सफलतापूर्वक बदल दिया गया है.');
define('TI_MESSAGE_CHANGEPASSWORD_ERROR','पासवर्ड परिवर्तन विफल रहा');
define('TI_MESSAGE_CHANGEPASSWORD_CURRENT_PASSWORD_WRONG','वर्तमान पासवर्ड गलत है');
define('TI_PLACEHOLDER_CHANGEPASSWORD_CURRENT_PASSWORD','वर्तमान पासवर्ड');
define('TI_PLACEHOLDER_CHANGEPASSWORD_NEW_PASSWORD','नया पासवर्ड');
define('TI_PLACEHOLDER_CHANGEPASSWORD_CONFIRM_NEW_PASSWORD','नए पासवर्ड की पुष्टि करें');

//------NOTICE PAGE------
define('TI_MAIN_HEADING_NOTICE','नोटिस प्रबंधित करें');
define('TI_SUB_HEADING1_NOTICE','सूचना सूची');
define('TI_SUB_HEADING2_NOTICE','नोटिस जोड़ें');
define('TI_SUB_HEADING3_NOTICE','नोटिस संपादित करें');
define('TI_TABLE_HEADING_NOTICE_NOTICE_SUBJECT','सूचना विषय');
define('TI_TABLE_HEADING_NOTICE_DATE','तारीख');
define('TI_TABLE_HEADING_NOTICE_NOTICE','नोटिस');
define('TI_LABEL_NOTICE_NOTICE_SUBJECT','सूचना विषय');
define('TI_LABEL_NOTICE_DATE','तारीख');
define('TI_LABEL_NOTICE_NOTICE','नोटिस');
define('TI_BUTTON_NOTICE_ADD_NOTICE','नोटिस जोड़ें');
define('TI_PLACEHOLDER_NOTICE_SUBJECT','विषय');
define('TI_PLACEHOLDER_NOTICE_DATE','तारीख');
define('TI_PLACEHOLDER_NOTICE_NOTICE','नोटिस');
define('TI_MESSAGE_NOTICE_SUCCESSFULLY','सूचना सफलतापूर्वक जोड़ा गया है.');
define('TI_MESSAGE_NOTICE_ERROR',' नोटिस को जोड़ने में त्रुटी है '. mysqli_error($con).'.');
define('TI_MESSAGE_POPUP_NOTICE_DELETE','क्या आप वाकई इस नोटिस को हटाना चाहते हैं?');
define('TI_MESSAGE_NOTIC_SUCCESSFULLY_EDIT','सूचना सफलतापूर्वक संपादित की गई है');
define('TI_BUTTON_NOTICE_EDIT_NOTICE','नोटिस संपादित करें');

//------NOTICE-STUDENT PAGE------
define('TI_MAIN_HEADING_NOTICESTUDENT','छात्रों के लिए सूचना प्रबंधित करें');
define('TI_SUB_HEADING1_NOTICESTUDENT','छात्र सूची');
define('TI_SUB_HEADING2_NOTICESTUDENT','नोटिस जोड़ें');
define('TI_TABLE_HEADING_NOTICESTUDENT_CATEGORY_NAME','श्रेणी नाम');
define('TI_TABLE_HEADING_NOTICESTUDENT_SUBCATEGORY_NAME','उपश्रेणी नाम');
define('TI_TABLE_HEADING_NOTICESTUDENT_CENTER_NAME','केंद्र का नाम');
define('TI_TABLE_HEADING_NOTICESTUDENT_STUDENT_NAME','छात्र का नाम');
define('TI_TABLE_HEADING_NOTICESTUDENT_FATHER_NAME','पिता का नाम');
define('TI_BUTTON_NOTICESTUDENT_CHECKALL','&nbsp;सभी को चुने');
define('TI_BUTTON_NOTICESTUDENT_SUBMIT','जमा करें');
define('TI_MESSAGE_NOTICESTUDENT_SUCCESSFULLY','सूचना सफलतापूर्वक भेजा गया है');
define('TI_MESSAGE_NOTICESTUDENT_ERROR',' त्रुटि नोटिस जोड़ा विफल रहा' . mysqli_error($con).'.');
define('TI_MESSAGE_NOTICESTUDENT_ERROR_SELECT_STUDENT_FIRST','कृपया छात्र का नाम पहले चुनें');

//------NOTICE-CENTER PAGE------
define('TI_MAIN_HEADING_NOTICECENTER','सेंटर के लिए सूचना प्रबंधित करें');
define('TI_SUB_HEADING1_NOTICECENTER','केंद्र सूची');
define('TI_TABLE_HEADING_NOTICECENTER_CENTER_NAME','केंद्र का नाम');
define('TI_BUTTON_NOTICECENTER_CHECKALL','&nbsp;सभी को चुने');
define('TI_BUTTON_NOTICECENTER_SUBMIT','जमा करें');
define('TI_MESSAGE_NOTICECENTER_SUCCESSFULLY','सूचना सफलतापूर्वक भेजा गया है');
define('TI_MESSAGE_NOTICECENTER_ERROR',' त्रुटि नोटिस जोड़ा विफल रहा' . mysqli_error($con).'.');
define('TI_MESSAGE_NOTICECENTER_ERROR_SELECT_CENTER_FIRST','कृपया केंद्र का नाम पहले चुनें');

//------SELECTRESULT PAGE------
define('TI_MAIN_HEADING_SELECTRESULT','परिणाम देखें');
define('TI_SUB_HEADING1_SELECTRESULT','परिणाम देखें');
define('TI_LABEL_SELECTRESULT_CATEGORY_NAME','श्रेणी नाम');
define('TI_LABEL_SELECTRESULT_CENTER_NAME','केंद्र का नाम');
define('TI_DROPDOWN_SELECTRESULT_CENTER_NAME','कृपया केंद्र का नाम चुनें');
define('TI_DROPDOWN_SELECTRESULT_CATEGORY_NAME','कृपया श्रेणी का नाम चुनें');
define('TI_BUTTON_SELECTRESULT_SEARCH_STUDENT','छात्र खोजें');
define('TI_TABLE_HEADING_SELECTRESULT_STUDENT_NAME','छात्र का नाम');
define('TI_TABLE_HEADING_SELECTRESULT_CENTER_NAME','केंद्र का नाम');
define('TI_TABLE_HEADING_SELECTRESULT_CATEGORY_NAME','श्रेणी नाम');
define('TI_SUB_HEADING3_SELECTRESULT','परिणाम खोजें');

//------RESULTLIST PAGE------
define('TI_MAIN_HEADING_RESULTLIST','परिणाम: ');
define('TI_SUB_HEADING1_RESULTLIST','परिणाम का इतिहास');
define('TI_LABEL_RESULTLIST_EXAM_NAME','परीक्षा का नाम');
define('TI_LABEL_RESULTLIST_CATEGORY_NAME','श्रेणी नाम');
define('TI_LABEL_RESULTLIST_SUB_CATEGORY_NAME','उपश्रेणी नाम');
define('TI_LABEL_RESULTLIST_SUBJECT_NAME','विषय नाम');
define('TI_LABEL_RESULTLIST_TAKE_EXAM_DATE','परीक्षा देने कि तिथि');
define('TI_BUTTON_RESULTLIST_VIEW_RESULT','परिणाम देखें');

//------HOME PAGE------
define('TI_MANAGE_HEADING_HOME','छात्र डैशबोर्ड');
define('TI_SUBHEADING1_HOME','वर्ग');//2
define('TI_SUBHEADING2_HOME','परीक्षा');
define('TI_HOME_CHART_HEADING_CATEGORY_ADMIN','चार्ट प्रत्येक श्रेणी में छात्रों की संख्या दर्शाती है');
define('TI_HOME_CHART_HEADING_EXAM_ADMIN','पिछले 7 दिनों में छात्रों द्वारा उठाए गए परीक्षाओं को दर्शाती चार्ट');
define('TI_LABEL_T',' T:');
define('TI_LABEL_A',' A:');

//------DESBOARD PAGE------
define('TI_DESBOARD_ICON_DASHBOARD','डैशबोर्ड');//1--show all
define('TI_DESBOARD_ICON_BUY_EXAM', 'परीक्षा पैकेज');//2
define('TI_DESBOARD_ICON_EXAM', 'वस्तुनिष्ठ परीक्षा');//3
define('TI_DESBOARD_ICON_EXAM_SUBJECTIVE', 'व्यक्तिपरक परीक्षा');//3
define('TI_DESBOARD_ICON_VIEW_PRACTICE_TEST', 'अभ्यास परीक्षा');//5
define('TI_DESBOARD_ICON_VIEW_RESULT_SUBJECTIVE', 'व्यक्तिपरक परिणाम');//4
define('TI_DESBOARD_ICON_VIEW_RESULT', 'वस्तुनिष्ठ परिणाम');//4
define('TI_DESBOARD_ICON_VIEW_PRACTICE_TEST_HISTORY', 'अभ्यास परिणाम');//6
define('TI_DESBOARD_ICON_PAYMENT_MODULES_PAYUMONEY', 'पेउमनी');//7
define('TI_DESBOARD_ICON_PAYMENT_MODULES_PAYPAL', 'पेपॉल');//8
define('TI_DESBOARD_ICON_LANGUAGES','भाषा');//9
define('TI_DESBOARD_ICON_NOTICE', 'नोटिस');//10
define('TI_DESBOARD_ICON_CONTACTUS', 'हमसे संपर्क करें');//11






// ------LEFT MENU PAGE------
define('TI_LEFT_MENU_DASHBOARD','डैशबोर्ड');//1--show all
define('TI_LEFT_MENU_EXAM', 'मुख्य परीक्षा');//6
define('TI_LEFT_MENU_EXAM_OBJECTIVE', 'वस्तुनिष्ठ');//5
define('TI_LEFT_MENU_EXAM_SUBJECTIVE', 'व्यक्तिपरक ');//5
define('TI_LEFT_MENU_EXAM_PRACTICE', 'अभ्यास');//6
define('TI_LEFT_MENU_EXAM_RESULT', 'परिणाम');//6
define('TI_LEFT_MENU_EXAM_RESULT_OBJECTIVE','वस्तुनिष्ठ');//6
define('TI_LEFT_MENU_EXAM_RESULT_SUBJECTIVE', 'व्यक्तिपरक ');//6
define('TI_LEFT_MENU_EXAM_RESULT_PRACTICE', 'अभ्यास');//6
define('TI_LEFT_MENU_BUY_EXAM', 'परीक्षा पैकेज');//6
define('TI_LEFT_MENU_VIEW_RESULT', 'मुख्य परीक्षा परिणाम');//10
define('TI_LEFT_MENU_SUBJECTIVE_MOCK_EXAM', 'विषय मॉक परीक्षा');//10

define('TI_LEFT_MENU_VIEW_PRACTICE_TEST', 'अभ्यास परीक्षा');//10
define('TI_LEFT_MENU_VIEW_PRACTICE_TEST_HISTORY', 'अभ्यास परीक्षा का इतिहास');//10
define('TI_LEFT_MENU_NOTICE', 'नोटिस');//11
define('TI_LEFT_MENU_SETTINGS','सेटिंग्स');//extra 
define('TI_LEFT_MENU_LANGUAGES','भाषा');//12
define('TI_LEFT_MENU_USER', 'उपयोगकर्ता');//13
define('TI_LEFT_MENU_PAYMENT_MODULES', 'वॉलेट रिफिल');//14
define('TI_LEFT_MENU_PAYMENT_MODULES_PAYUMONEY', 'पेउमनी');//14
define('TI_LEFT_MENU_PAYMENT_MODULES_PAYPAL', 'पेपॉल');//14
define('TI_LEFT_MENU_CONTACTUS', 'हमसे संपर्क करें');//11

define('TI_LEFT_MENU_HEADING_BUY_EXAM', 'परीक्षा खरीदें');//6
define('TI_LEFT_MENU_BUY_EXAM_PACKAGES', 'परीक्षा पैकेज');//6
define('TI_LEFT_MENU_BUY_EXAM_SINGLE', 'एकल परीक्षा');//6


//------MATATAG PAGE------
define('TI_MANAGE_MATATAG_TITLE','इ-एडुमास्टर - टेस्टक्वेस्ट ई-लर्निंग द्वारा ऑनलाइन परीक्षा प्रणाली: ');

//------MAIN HEADER PAGE--------
define('TI_MAIN_HEADER_ACCOUNT','लेखा');
define('TI_MAIN_HEADER_STUDENT_PANEL','छात्र पैनल');
define('TI_MAIN_HEADER_PROFILE','प्रोफाइल');
define('TI_MAIN_HEADER_LOGOUT','लॉग आउट करे');
define('TI_MAIN_HEADER_CHANGE_PASSWORD','पासवर्ड बदलें');
define('TI_MAIN_HEADER_WALLET_HISTORY','पासबुक');

//------PAGE CURRENCY--------
define('TI_MAIN_HEADING_CURRENCY','मुद्रा प्रबंधित करें');
define('TI_SUB_HEADING1_CURRENCY','मुद्रा सूची');
define('TI_SUB_HEADING2_CURRENCY','मुद्रा जोड़ें');
define('TI_SUB_HEADING3_CURRENCY','मुद्रा संपादित करें');
define('TI_TABLE_HEADING_CURRENCY_NAME','मुद्रा का नाम');
define('TI_TABLE_HEADING_CURRENCY_CODE','मुद्रा कोड');
define('TI_TABLE_HEADING_CURRENCY_SET_AS_DEFAULT','डिफाल्ट के रूप में सेट');
define('TI_TABLE_HEADING_CURRENCY_ANS_SET_AS_DEFAULT','Default');
define('TI_LABEL_CURRENCY_SET_AS_DEFAULT','डिफ़ॉल्ट सेट के रूप में मुद्रा');
define('TI_BUTTON_CURRENCY_ADD_CURRENCY','मुद्रा जोड़ें');
define('TI_LABEL_CURRENCY_CURRENCY_TITLE','मुद्रा शीर्षक');
define('TI_LABEL_CURRENCY_CURRENCY_CODE','मुद्रा कोड');
define('TI_LABEL_CURRENCY_CURRENCY_SYMBOL','मुद्रा प्रतीक');
define('TI_LABEL_CURRENCY_SORT_ORDERY','मुद्रा सॉर्ट क्रम');
define('TI_PLACEHOLDER_CURRENCY_CURRENCY_TITLE','मुद्रा का नाम');
define('TI_PLACEHOLDER_CURRENCY_CURRENCY_CODE','मुद्रा कोड');
define('TI_PLACEHOLDER_CURRENCY_CURRENCY_SYMBOL','मुद्रा प्रतीक');
define('TI_PLACEHOLDER_CURRENCY_SORT_ORDERY','मुद्रा सॉर्ट क्रम');
define('TI_MESSAGE_CURRENCY_SUCCESSFULLY','मुद्रा योजक सफलतापूर्वक.');
define('TI_MESSAGE_CURRENCY_ERROR',' त्रुटि मुद्रा जोड़ा गया'. mysqli_error($con).'.');
define('TI_BUTTON_CURRENCY_EDIT_CURRENCY','मुद्रा संपादित करें');
define('TI_MESSAGE_CURRENCY_EDIT_SUCCESSFULLY','मुद्रा को सफलतापूर्वक संपादित किया गया.');
define('TI_MESSAGE_CURRENCY_EDIT_ERROR','त्रुटि मुद्रा संपादित '. mysqli_error($con).'.');
define('TI_MESSAGE_POPUP_CURRENCY_DELETE','क्या आप वाकई इस मुद्रा को हटाना चाहते हैं?');

//------Page Terms & conditions --------

define('TI_MAIN_HEADING_TERMSANDCONDITIONS','नियम व शर्त');
define('TI_SUB_HEADING1_TERMSANDCONDITIONS','नियम व शर्त');
define('TI_HEADING_TERMSANDCONDITIONS_LEGEND','पौराणिक जानकारी');
define('TI_HEADING_TERMSANDCONDITIONS_CIRCLE_ANSWERED','उत्तर');
define('TI_HEADING_TERMSANDCONDITIONS_CIRCLE_NOTANSWERED','उत्तर नही दिया');
define('TI_HEADING_TERMSANDCONDITIONS_CIRCLE_ANSWERED_MARKED','उत्तर दिया और चिन्हांकित');
define('TI_HEADING_TERMSANDCONDITIONS_CIRCLE_NOTVISITED','नहीं देखा');
define('TI_HEADING_TERMSANDCONDITIONS_CIRCLE_MARKED','चिह्नित');
define('TI_TERMSANDCONDITIONS_CHECKBOK_MESSAGE','<b>मुझे प्रदान किया गया कंप्यूटर उचित कार्यशील स्थिति में है मैंने ऊपर दिए गए निर्देशों को पढ़ और समझ लिया है</b>');
define('TI_BUTTON_TERMSANDCONDITIONS_START_EXAM','परीक्षा प्रारंभ करें');
define('TI_MESSAGE_TERMSANDCONDITIONS_ACCEPTTHETERMS','कृपया नियम एवं शर्तें स्वीकार करें');
define('TI_BUTTON_TERMSANDCONDITIONS_FINISH_EXAM','परीक्षा समाप्त');

//------Exam Button --------


define('TI_MARK_FOR_REVIEW_NEXT_BUTTON','चिन्हित कर आगे जायें');
define('TI_MARK_FOR_SAVE_NEXT_BUTTON','सुरक्षित कर आगे जायें');
define('TI_MARK_FOR_SAVE_BUTTON','दर्ज करें');
define('TI_MARK_FOR_REVIEW_BUTTON','समीक्षा के लिए');
define('TI_EXAM_ERROR_ON_DATE',' तारीख पर  ');
define('TI_PREVIOUS_BUTTON','पीछे जाये ');
define('TI_NEXT_BUTTON','आगामी');
define('TI_CLEAR_ANSWER_BUTTON','उत्तर हटाये');
define('TI_SUBMITALERT_MESSAGE','क्या आप वाकई परीक्षा जमा करना चाहते हैं?');
define('TI_FINISH_BUTTON','समाप्त');
define('TI_LABEL_QUESTION_PALETTE','प्रश्न पैलेट');
define('TI_LABEL_TOTAL_MARKS','कुल अंक');
define('TI_LABEL_TOTAL_QUESTIONS','कुल प्रश्न');
define('TI_LABEL_QUESTION_DURATION','अवधि');
define('TI_LABEL_QUESTION_MIN','मिनट');
define('TI_LABEL_QUESTION_EXAM','परीक्षा:');
define('TI_LABEL_QUESTION_TIME_LEFT','शेष समय');
define('TI_LABEL_QUESTION_NEGATIVE_MARK','नकारात्मक अंक');
define('TI_LABEL_TIME_REMAINING','समय शेष');
define('TI_EXAM_TIME_FINISH_ALERT','आप परीक्षा समाप्त करने के लिए समय सीमा तक पहुंच गए हैं।');

define('TI_LABEL_MAIN_EXAM_ANSWER','उत्तर ');
define('TI_PLACEHOLDER_MAIN_EXAM_ANSWER','अपना उत्तर लिखें');

define('TI_LABEL_MAIN_EXAM_QUESTION_NO','प्रश्न संख्या.');
define('TI_MAIN_HEADING_MAINEXAM','टैब्स&nbsp;<i class="icon-arrow-right"></i>');
define('TI_SUB_HEADING1_MAINEXAM_HINT','संकेत');
define('TI_MAIN_EXAM_ERROR_NO_ANSWER_SELECTED','कोई जवाब चयनित नहीं');
define('TI_MAIN_EXAM_ERROR_FINISH_EXAM','परीक्षा समाप्त करें');
define('TI_MAIN_EXAM_ERROR_AUDIO_ELEMENT','आपका ब्राउजर में ऑडियो तत्व समर्थित नहीं है.');
define('TI_MAIN_EXAM_ERROR_VIDEO_ELEMENT','आपका ब्राउज़र में वीडियो टैग समर्थित नहीं है.');
define('TI_MAIN_EXAM_INFORMATION','<i class="icon-arrow-left"></i>&nbsp; परिचय पंक्ति');
define('TI_SUB_HEADING1_MAINEXAM_MARKS','अंक: ');


//------VIEW EXAM QUESTION------
define('TI_BUTTON_VIEW_EXAM_QUESTION_SECTION_ALL','सभी प्रश्न');

//------PAGE EXAM BUY--------
define('TI_MAIN_HEADING_EXAMBUY','परीक्षा पैकेज');
define('TI_SUB_HEADING1_EXAMBUY','परीक्षा पैकेज सूची');
define('TI_BUTTON_EXAMBUY_BUYNOW','अभी खरीदें');
define('TI_BUTTON_EXAMBUY_ALLTEADYBUY','पहले से खरीदी गई और समाप्ति तिथि: ');

define('TI_MESSAGE_EXAMBUY_PACKAGES_CHECK_ABALITT','पैकेज उपलब्ध नहीं हैं। कृपया प्रतीक्षा करे...');


define('TI_MESSAGE_PACKAGES_FREE','फ्री');
define('TI_MESSAGE_PACKAGES_WALLET_AMOUNT_LOW','वॉलेट की राशि कम है। कृपया रिचार्ज करें');
define('TI_MESSAGE_POPUP_PACKAGES_BUY','क्या आप वाकई इस पैकेज को खरीदना चाहते हैं?');
define('TI_HEADING_POPUP_PACKAGES_BUY_CONFIRMATION', 'पैकेज खरीदें पुष्टिकरण!');
define('TI_PACKAGES_LAVEL_TOTAL_QUESTIOIN','कुल प्रश्न');
define('TI_PACKAGES_DIFFICULTY_LAVEL_EASY_QUESTION','आसान प्रश्न');
define('TI_PACKAGES_DIFFICULTY_LAVEL_MEDIUM_QUESTION','मध्यम प्रश्न');
define('TI_PACKAGES_DIFFICULTY_LAVEL_HARD_QUESTION','मुश्किल प्रश्न ');

//--------------Exam result Page---------------------------
define('TI_EXAM_RESULT_ERROR_AFTER_DAYS_STATUS','&nbsp; यह परीक्षा पहले ही ली जा चुकी है! ');
define('TI_EXAM_RESULT_ERROR_AFTER_DAYS','आप इस परीक्षा को बाद मे लेने में सक्षम होंगे  |');
define('TI_EXAM_RESULT_ERROR_DAY',' दिन बाद इस');
define('TI_MAIN_HEADING_EXAM_RESULT','परिणाम प्रबंधित करें');
define('TI_SUB_HEADING1_EXAM_RESULT','जानकारी');
define('TI_SUB_HEADING2_EXAM_RESULT','मुद्रा जोड़ें');
define('TI_SUB_HEADING3_EXAM_RESULT','मुद्रा संपादित करें');
define('TI_MAIN_EXAM_RESULT_MESSAGE_SUBMITTED_SUCCESSFULLY','परीक्षा सफलतापूर्वक सबमिट की गई');
define('TI_MAIN_EXAM_RESULT_MESSAGE_SUBMITTED_SUCCESSFULLY_ERROR_IN_MAIL','परीक्षा सफलतापूर्वक सबमिट की गई लेकिन मेल भेजने में त्रुटि');
define('TI_MAIN_EXAM_RESULT_WINDOW_CLOSED_AUTO','परीक्षा सफलतापूर्वक सबमिट की गई <br/> क्षमा करें! यदि आप पृष्ठ को रीफ्रेश करते हैं <br/> कुछ सेकंड के बाद विंडो ऑटो बंद हो जाती है');

//--------------Main Exam result History Page---------------------------
define('TI_MAIN_HEADING_MAIN_EXAM_RESULT_HISTORY','मुख्य टेस्ट इतिहास');
define('TI_SUB_HEADING1_MAIN_EXAM_RESULT_HISTORY_HISTORY','मुख्य टेस्ट इतिहास');
define('TI_TABLE_HEADING_MAIN_EXAM_RESULT_HISTORY_EXAM_NAME','परीक्षा का नाम');
define('TI_TABLE_HEADING_MAIN_EXAM_RESULT_HISTORY_CATEGORY_NAME','श्रेणी नाम');
define('TI_TABLE_HEADING_MAIN_EXAM_RESULT_HISTORY_SUB_CATEGORY_NAME','उपश्रेणी नाम');
define('TI_TABLE_HEADING_MAIN_EXAM_RESULT_HISTORY_SUBJECT_NAME','विषय नाम');
define('TI_TABLE_HEADING_MAIN_EXAM_RESULT_HISTORY_TAKE_EXAM_DATE','परीक्षा देने कि तिथि');
define('TI_TABLE_HEADING_MAIN_EXAM_RESULT_HISTORY_MARKS','अंक');
define('TI_BUTTON_MAIN_EXAM_RESULT_HISTORY_VIEW_RESULT','परिणाम देखें');
define('TI_BUTTON_MAIN_EXAM_RESULT_HISTORY_CERTIFICATE','प्रमाणपत्र');
define('TI_BUTTON_MAIN_EXAM_RESULT_HISTORY_RESULT_AWAITED','परिणाम की प्रतीक्षा है');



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

//--------------Main Exam result Page---------------------------
define('TI_MAIN_HEADING_MAIN_EXAM_RESULT',' वस्तुनिष्ठ परीक्षा का परिणाम : ');
define('TI_SUB_HEADING1_MAIN_EXAM_RESULT_INFORMATION','संक्षिप्त');
define('TI_SUB_HEADING2_MAIN_EXAM_RESULT_INFORMATION','विस्तृत');

//------Exam List PAGE------
define('TI_MAIN_HEADING_EXAM_OBJECTIVE_LIST',' वस्तुनिष्ठ परीक्षा सूची का प्रबंधन करें');
define('TI_MAIN_HEADING_EXAMLIST','परीक्षा सूची प्रबंधित करें');
define('TI_SUB_HEADING1_EXAMLIST','परीक्षा सूची');
define('TI_TABLE_HEADING_EXAMLIST_EXAM_NAME','परीक्षा का नाम');
define('TI_LABEL_EXAMLIST_EXPIRY_DATE','समाप्ति तिथि');
define('TI_BUTTON_EXAMLIST_TAKE_EXAM','परीक्षा लो');

//--------------Wallet History Page---------------------------
define('TI_MAIN_HEADING_WALLET_HISTORY','पासबुक');
define('TI_SUB_HEADING1_WALLET_HISTORY','लेन देन विवरण');
define('TI_TABLE_HEADING_WALLET_HISTORY_DATE','तारीख');
define('TI_TABLE_HEADING_WALLET_HISTORY_AMOUNT_IN','क्रेडिट');
define('TI_TABLE_HEADING_WALLET_HISTORY_AMOUNT_OUT','डेबिट');
define('TI_TABLE_HEADING_WALLET_HISTORY_NET_BALANCE','कुल शेष');
define('TI_TABLE_HEADING_WALLET_HISTORY_REMARK','टिप्पणी');
define('TI_TABLE_HEADING_WALLET_HISTORY_RESULT_HISTORY_MARKS','अंक');

//------STUDENT PROFILE PAGE------
define('TI_MAIN_HEADING_STUDENT_PROFILE','प्रोफ़ाइल प्रबंधित करें');
define('TI_SUB_HEADING1_STUDENT_PROFILE','प्रोफाइल एडिट करें');
define('TI_LABEL_STUDENT_PROFILE_STUDENT_FIRST_NAME','पहला नाम');
define('TI_LABEL_STUDENT_PROFILE_STUDENT_SECOND_NAME','दूसरा नाम (वैकल्पिक)');
define('TI_LABEL_STUDENT_PROFILE_STUDENT_SURNAME','उपनाम');
define('TI_LABEL_STUDENT_PROFILE_STUDENT_DATEOFBIRTH','जन्म की तारीख');
define('TI_LABEL_STUDENT_PROFILE_STUDENT_PHONENO','फोन नंबर');
define('TI_LABEL_STUDENT_PROFILE_STUDENT_STREET','स्ट्रीट / स्थान');
define('TI_LABEL_STUDENT_PROFILE_STUDENT_COUNTRY','देश');
define('TI_LABEL_STUDENT_PROFILE_STUDENT_COUNTY_STATE','क्षेत्र / राज्य');
define('TI_LABEL_STUDENT_PROFILE_STUDENT_CITY_NAME','शहर का नाम');
define('TI_LABEL_STUDENT_PROFILE_STUDENT_CITY_BLOCK','खंड');
define('TI_LABEL_STUDENT_PROFILE_STUDENT_NAME_OF_INSTITUTION','संस्था का नाम');
define('TI_LABEL_STUDENT_PROFILE_STUDENT_USER_NAME','उपयोगकर्ता नाम');
define('TI_DROPDOWN_STUDENT_PROFILE_STUDENT_COUNTRY','कृपया देश का चयन करें');
define('TI_DROPDOWN_STUDENT_PROFILE_STUDENT_STATE','कृपया क्षेत्र / राज्य का चयन करें');
define('TI_DROPDOWN_STUDENT_PROFILE_STUDENT_NAME_OF_INSTITUTION','कृपया संस्था का नाम चुनें');
define('TI_BUTTON_STUDENT_PROFILE_EDIT','प्रोफाइल एडिट करें');
define('TI_STUDENT_PROFILE_SUCCESSFULLY_MESSAGE','प्रोफ़ाइल सफलतापूर्वक संपादित की गई');
define('TI_STUDENT_PROFILE_MYSQL_ERROR',' त्रुटि प्रोफ़ाइल संपादित'. mysqli_error($con).'.');

//------HISTORY MAIN RESULT PAGE------
define('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_EXAM_NAME','परीक्षा का नाम');
define('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_SUBJECT','विषय');
define('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_TOTAL_QUESTIOIN','कुल प्रश्न');
define('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_TOTAL_MARKS','कुल अंक');
define('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_USER_SCORE','कुल प्राप्तांक');
define('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_PASSING_SCORE',' न्यूनतम अहर्ता');
define('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_NEGATIVE_MARKS','नकारात्मक अंक');
define('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_CORRECT_ANSWER','सही उत्तर');
define('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_WRONG_ANSWER','गलत उत्तर ');
define('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_NOT_ATTEMPTED','प्रयास नहीं किया');
define('TI_BUTTON_HISTORY_MAIN_RESULT_PRINT','छाप');
define('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_STATUS','स्थिति');
define('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_NOT_ANSWER','उत्तर नही दिया');

//------NOTICE PAGE------
define('TI_BUTTON_NOTICE_BY_ADMIN','व्यवस्थापक द्वारा पोस्ट');
define('TI_BUTTON_NOTICE_BY_CENTER','केंद्र द्वार पोस्ट');
define('TI_BUTTON_DELETE_NOTICE','हटाना');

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
define('TI_TABLE_HEADING_CONTACT_NAME','संपर्क नाम');
//------Exam List PAGE------
define('TI_MAIN_HEADING_PRACTICELIST','अभ्यास परीक्षा सूची प्रबंधित करें');
define('TI_SUB_HEADING1_PRACTICELIST','परीक्षा सूची');
define('TI_TABLE_HEADING_PRACTICELIST_EXAM_NAME','परीक्षा का नाम');
define('TI_BUTTON_PRACTICEMLIST_TAKE_EXAM','परीक्षा लो');

//------PAYUMONEY WALLET------
define('TI_MAIN_HEADING_PAYUMONEY','विद्यार्थी वॉलेट रीफिल (PayUmoney)');
define('TI_SUB_HEADING1_PAYUMONEY','छात्र वॉलेट रीफिल');
define('TI_LABEL_PAYUMONEY_DEPOSITE_AMOUNT_IN_WALLET','वॉलेट में जमा राशि');
define('TI_PLACEHOLDER_PAYUMONEY_DEPOSITE_AMOUNT_IN_WALLET','राशि');
define('TI_BUTTON_PAYUMONEY_DEPOSITE_AMOUNT','जमा राशि');
define('TI_SUB_HEADING2_PAYUMONEY','वॉलेट रिफिल पुष्टिकरण');
define('TI_LABEL_PAYUMONEY_DEPOSITE_SUREWALLETWITH','ज़रूर, आप वॉलेट के साथ फिर से भरना चाहते हैं');
define('TI_BUTTON_PAYUMONEY_SURE','ज़रूर');
define('TI_MESSAGE_PAYUMONEY_SUCCESSFULLY','वॉलेट फिर से भरना सफलतापूर्वक');
define('TI_MAIN_HEADING_PAYUMONEY_FAILURE','बटुआ फिर से भरना विफलता');
define('TI_SUB_HEADING1_PAYUMONEY_FAILURE','असफलता का कारण');
define('TI_MAIN_HEADING_PAYUMONEY_SUCCESS','वॉलेट फिर से भरना सफलतापूर्वक');
define('TI_SUB_HEADING1_PAYUMONEY_SUCCESS','वॉलेट रिफिल सूचना');
define('TI_MESSAGE_PAYUMONEY_SUCCESS','लेनदेन सफल');

//------CERTIFICATE PDF------
define('TI_TABLE_HEADING_CERTIFICATE_PDF_SUBJECT_NAME','विषय नाम');
define('TI_TABLE_HEADING_CERTIFICATE_PDF_MAX_MARKS','अधिकतम अंक');
define('TI_TABLE_HEADING_CERTIFICATE_PDF_MARKS_SCORED','दर्ज़ स्कोर');
define('TI_TABLE_HEADING_CERTIFICATE_PDF_PERCENTAGE','प्रतिशत');

//------PAYPAL WALLET------
define('TI_MAIN_HEADING_PAYPAL','विद्यार्थी वॉलेट रीफिल (पेपैल)');
define('TI_SUB_HEADING1_PAYPAL','छात्र वॉलेट रीफिल');
define('TI_LABEL_PAYPAL_DEPOSITE_AMOUNT_IN_WALLET','वॉलेट में जमा राशि');
define('TI_PLACEHOLDER_PAYPAL_DEPOSITE_AMOUNT_IN_WALLET','रकम');
define('TI_BUTTON_PAYPAL_DEPOSITE_AMOUNT','जमा राशि');
define('TI_SUB_HEADING2_PAYPAL','वॉलेट रिफिल पुष्टिकरण');
define('TI_LABEL_PAYPAL_DEPOSITE_SUREWALLETWITH','ज़रूर, आप वॉलेट के साथ फिर से भरना चाहते हैं');
define('TI_BUTTON_PAYPAL_SURE','ज़रूर');
define('TI_MESSAGE_PAYPAL_SUCCESSFULLY','वॉलेट फिर से भरना सफलतापूर्वक');
define('TI_MAIN_HEADING_PAYPAL_FAILURE','बटुआ फिर से भरना विफलता');
define('TI_SUB_HEADING1_PAYPAL_FAILURE','असफलता का कारण');
define('TI_MAIN_HEADING_PAYPAL_SUCCESS','वॉलेट फिर से भरना सफलतापूर्वक');
define('TI_SUB_HEADING1_PAYPAL_SUCCESS','वॉलेट रिफिल सूचना');
define('TI_MESSAGE_PAYPAL_SUCCESS','लेनदेन सफल');

//------Student Mail------

define('TI_STUDENT_REGISTRATION_MAIL_MYSQL_ERROR',' पंजीकरण सफलतापूर्वक है लेकिन मेल भेजने मे असमर्थ है '. mysqli_error($con).'.');
define('TI_STUDENT_REGISTRATION_MAIL_CONFIRM','<strong> बधाई </ strong> आपका खाता बना दिया गया है, कृपया खाते को सक्रिय करने के लिए अपना मेल (इनबॉक्स या स्पैम) की जांच करें। <br/> यदि आप मेल नहीं प्राप्त करते हैं तो कृपया नीचे दिए गए बटन पर क्लिक करें, फिर से भेजें मेल। ') ;
define('TI_STUDENT_REGISTRATION_BUTTON_RESEND','मेल फिर से भेजें');
define('TI_STUDENT_REGISTRATION_MAIL_SEND_SUCCESS','मेल भेज दिया गया है क्रपया आप मेल कि जांच करें');
define('TI_STUDENT_REGISTRATION_MAIL_RESEND_ERROR',' मेल नहीं भेजा जा सका '. mysqli_error($con).'.');
define('TI_STUDENT_REGISTRATION_ACCOUNT_ACTIV','खाता सक्रिय है');
define('TI_STUDENT_REGISTRATION_ACCOUNT_ALLREADY_ACTIVE','खाता पहले से सक्रिय है');
define('TI_STUDENT_REGISTRATION_BUTTON_LOGIN','लॉग इन करें');
define('TI_STUDENT_REGISTRATION_ACCOUNT_ACTIVE_SUCCESSFULLY','<strong> बधाई </ strong> आपका खाता सफलतापूर्वक सक्रिय है, कृपया लॉगिन करें') ;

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
define('TI_CONTENT_AREA_HEADING4','Marks scored in exam');



//------SUBJECTIVE EXAM PAGE------
define('TI_MAIN_HEADING_SUBJECTIVE_EXAM','व्यक्तिपरक परीक्षा का प्रबंधन करें');
define('TI_SUB_HEADING1_SUBJECTIVE_EXAM','व्यक्तिपरक परीक्षा सूची');
define('TI_SUB_HEADING2_SUBJECTIVE_EXAM','व्यक्तिपरक परीक्षा जोड़ें');
define('TI_SUB_HEADING3_SUBJECTIVE_EXAM','व्यक्तिपरक परीक्षा को संपादित करें');
define('TI_BUTTON_SUBJECTIVE_EXAM_CALCULATE_RANK','रैंक की गणना');
define('TI_LABEL_SUBJECTIVE_EXAM_FACULTY','अध्यापक');
define('TI_PLACEHOLDER_SUBJECTIVE_FACULTY_NAME','अध्यापक का नाम');
define('TI_DROPDOWN_EXAM_SUBJECTIVE_FACULTY_NAME','कृपया शिक्षक का नाम चुनें');
define('TI_LABEL_SUBJECTIVE_EXAM_TIME','परीक्षा का समय');
define('TI_PLACEHOLDER_SUBJECTIVE_EXAM_TIME','परीक्षा का समय');
define('TI_LABEL_SUBJECTIVE_EXAM_DATE_FOR_DID','परिणाम दिखाने की तिथि');
define('TI_PLACEHOLDER_SUBJECTIVE_EXAM_TIME_DATE_FOR_DID','परिणाम दिखाने की तिथि');
define('TI_TABLE_HEADING_SUBJECTIVE_EXAM_EXAM_NAME','परीक्षा का नाम');
define('TI_TABLE_HEADING_SUBJECTIVE_EXAM_CATEGORY_NAME','श्रेणी नाम'); 
define('TI_TABLE_HEADING_SUBJECTIVE_EXAM_SUBCATEGORY_NAME','उपश्रेणी नाम'); 
define('TI_TABLE_HEADING_SUBJECTIVE_EXAM_SUBJECT_NAME','विषय नाम'); 
define('TI_TABLE_HEADING_SUBJECTIVE_EXAM_DATE','परीक्षा की तारीख');
define('TI_TABLE_HEADING_SUBJECTIVE_EXAM_TIME','समय');
define('TI_TABLE_HEADING_EXAMLIST_EXAM_START_DATE','परीक्षा की तारीख');
define('TI_TABLE_HEADING_EXAMLIST_EXAM_START_TIME','परीक्षा का समय');
define('TI_BUTTON_TERMSANDCONDITIONS_COMPLETE_EXAM','परीक्षा पूरी करे');
define('TI_BUTTON_TERMSANDCONDITIONS_START_SUBJECTIVE_EXAM','परीक्षा समाप्त हो गई: ');
define('TI_BUTTON_TERMSANDCONDITIONS_END_SUBJECTIVE_EXAM','परीक्षा प्रारंभ: ');
define('TI_BUTTON_PRATICE_TEST_LIST_COMPLETE_EXAM','परीक्षा पूरी करे');
define('TI_BUTTON_PRATICE_TEST_LIST_FINISH_EXAM','परीक्षा समाप्त');
define('TI_TOOLTIP_HEADING_PRACTILCE_EXAM_QUESTION','प्रश्न'); 
define('TI_CHECK_STATUS_EXAM_STAET','परीक्षा शुरू होती है: ');
define('TI_BUTTON_PRACTILCE_EXAM_FINISH','परीक्षा समाप्त करें');
define('TI_MAIN_EXAM_FINISH_HEADING','वस्तुनिष्ठ परीक्षा समाप्त ');
define('TI_MAIN_EXAM_SUB_HEADING1','जानकारी');
define('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_MARKS','अंक');

//------PAGE EXAM BUY--------

define('TI_MAIN_HEADING_OBJECTIVE_EXAM_RESULT_HISTORY_GRAPH_STANSTANDARDISED_SCORE','मानकीकृत  प्राप्तांक ग्राफ़');
define('TI_MAIN_HEADING_OBJECTIVE_EXAM_RESULT_HISTORY_GRAPH_MARKS_PERCENTAGE','अंक प्रतिशत : ');
define('TI_MAIN_HEADING_OBJECTIVE_EXAM_VIEW_RESULT', ' वस्तुनिष्ठ परीक्षा का परिणाम देखें: ');
define('TI_BUTTON_MAIN_EXAM_RESULT_HISTORY_VIEW','देखें');
define('TI_SUB_HEADING1_OBJECTIVE_EXAM_RESULT_HISTORY_HISTORY','वस्तुनिष्ठ परीक्षा सूची');
define('TI_MAIN_HEADING_OBJECTIVE_EXAM_RESULT_HISTORY','वस्तुनिष्ठ परीक्षा का परिणाम देखें');
define('TI_SUB_HEADING1_OBJECTIVE_EXAM_RESULT_HISTORY_HISTORY_DETAIL_VIEW','वस्तुनिष्ठ परीक्षा: ');
define('TI_MAIN_HEADING_OBJECTIVE_EXAM_RESULT_HISTORY_DETAIL_VIEW','वस्तुनिष्ठ  परीक्षा के रिकॉर्ड');
define('TI_TABLE_HEADING_OBJECTIVE_EXAM_RESULT_HISTORY_EXAM_NAME','परीक्षा का नाम');
define('TI_TABLE_HEADING_OBJECTIVE_EXAM_RESULT_HISTORY_NO_OF_ATTEMPS','प्रयास की संख्या');
define('TI_TABLE_HEADING_OBJECTIVE_EXAM_RESULT_HISTORY_MARKS','अंक ');
define('TI_TABLE_HEADING_OBJECTIVE_EXAM_RESULT_HISTORY_AVERAGE','औसत');
define('TI_TABLE_HEADING_OBJECTIVE_EXAM_RESULT_HISTORY_STAND_DEVIATION','मानक विचलन');
define('TI_TABLE_HEADING_OBJECTIVE_EXAM_RESULT_HISTORY_Z_SCORE','जेड स्कोर');
define('TI_TABLE_HEADING_OBJECTIVE_EXAM_RESULT_HISTORY_STANSTANDARDISED_SCORE','मानकीकृत  प्राप्तांक');
define('TI_TABLE_HEADING_OBJECTIVE_EXAM_RESULT_HISTORY_EXAM_ATTEMPTED_DATE','परीक्षा देने का दिनांक');
define('TI_TABLE_HEADING_OBJECTIVE_EXAM_RESULT_HISTORY_TOPIC','विषय');
define('TI_TABLE_HEADING_OBJECTIVE_EXAM_RESULT_HISTORY_NO_OF_QUESTION','प्रश्न की संख्या');
define('TI_TABLE_FOOTER_HEADING_HISTORY_MAIN_RESULT_TOTAL_MARKS','कुल अंक');
define('TI_TABLE_FOOTER_HEADING_HISTORY_MAIN_RESULT_TOTAL_CORRECT_MARKS','कुल सही अंक');
define('TI_TABLE_FOOTER_HEADING_HISTORY_MAIN_RESULT_TOTAL_NEGATIVE_MARKS','कुल नकारात्मक  अंक');

//--------------SUBJECTIVE Exam result History Detail View Page---------------------------
define('TI_MAIN_HEADING_SUBJECTIVE_EXAM_RESULT_HISTORY',' व्यक्तिपरक परीक्षा के रिकॉर्ड');
define('TI_TABLE_HEADING_VIEWQUESTION_CORRECT_ANSWER','सही उत्तर');
define('TI_TABLE_HEADING_SUBJECTIVE_MAX_MARKS','अधिकतम अंक');
define('TI_TABLE_HEADING_SUBJECTIVE_MARKS','अंक');
define('TI_MAIN_HEADING_SUBJECTIVE_EXAM_RESULT_HISTORY_DETAIL_VIEW',' व्यक्तिपरक परीक्षा का रिकॉर्ड');
define('TI_SUB_HEADING1_SUBJECTIVE_EXAM_RESULT_HISTORY_HISTORY_DETAIL_VIEW','व्यक्तिपरक परीक्षा : ');
define('TI_TABLE_HEADING_SUBJECTIVE_EXAM_RESULT_HISTORY_EXAM_NAME','परीक्षा का नाम');
define('TI_TABLE_HEADING_SUBJECTIVE_EXAM_RESULT_HISTORY_NO_OF_ATTEMPS','प्रयास की संख्या');
define('TI_TABLE_HEADING_SUBJECTIVE_EXAM_RESULT_HISTORY_MARKS','अंक');
define('TI_TABLE_HEADING_SUBJECTIVE_EXAM_RESULT_HISTORY_AVERAGE','औसत');
define('TI_TABLE_HEADING_SUBJECTIVE_EXAM_RESULT_HISTORY_STAND_DEVIATION','मानक विचलन');
define('TI_TABLE_HEADING_SUBJECTIVE_EXAM_RESULT_HISTORY_Z_SCORE','जेड स्कोर');
define('TI_TABLE_HEADING_SUBJECTIVE_EXAM_RESULT_HISTORY_STANSTANDARDISED_SCORE','मानकीकृत  प्राप्तांक');
define('TI_TABLE_HEADING_SUBJECTIVE_EXAM_RESULT_HISTORY_EXAM_ATTEMPTED_DATE','परीक्षा देने का दिनांक');
define('TI_TABLE_HEADING_SUBJECTIVE_EXAM_RESULT_HISTORY_TOPIC','विषय');
define('TI_TABLE_HEADING_SUBJECTIVE_EXAM_RESULT_HISTORY_NO_OF_QUESTION','प्रश्न की संख्या');
define('TI_MAIN_HEADING_SUBJECTIVE_EXAM_VIEW_RESULT', 'व्यक्तिपरक  परीक्षा परिणाम देखें
: ');
define('TI_SUB_HEADING1_SUBJECTIVE_EXAM_RESULT_HISTORY_HISTORY','व्यक्तिपरक  परीक्षा');
define('TI_EXAM_RESULT_HISTORY_MARKS_NEGATIVE','अंक');
define('TI_MAIN_HEADING_PRATICE_EXAM_RESULT_HISTORY','प्रैक्टिस परीक्षा परिणाम का प्रबंधन करें');
define('TI_EXAM_FINISH_ERROR_1','परीक्षा पहले से ही जमा ');
define('TI_EXAM_FINISH_ERROR_2','कुछ गलत है, कृपया व्यवस्थापक से संपर्क करें');
define('TI_BUTTON_PRATICE_MAIN_LIST_COMPLETE_EXAM','परीक्षा पूरी करे');

define('TI_TABLE_HEADING_SUBJECTIVE_EVALUATE_REMARK','टिप्पणी');

//------PAGE EXAM BUY Individual--------
define('TI_MAIN_HEADING_EXAM_INDIVIDUAL','एकल परीक्षा खरीदें');
define('TI_SUB_HEADING1_EXAM_INDIVIDUAL','एकल परीक्षा सूची');
define('TI_BUTTON_EXAM_INDIVIDUAL_BUYNOW','अभी खरीदें');
define('TI_BUTTON_EXAM_INDIVIDUAL_ALLTEADYBUY','पहले से खरीदे गए और समाप्त हो रहे हैं: ');
define('TI_MESSAGE_EXAM_INDIVIDUAL_PACKAGES_CHECK_ABALITT','<b>परीक्षा उपलब्ध नहीं है। कृपया प्रतीक्षा करें...</b>');

define('TI_MESSAGE_EXAM_INDIVIDUAL_FREE','फ्री');
define('TI_MESSAGE_EXAM_INDIVIDUAL_WALLET_AMOUNT_LOW','वॉलेट राशि लो.प्लीज रिचार्ज ');
define('TI_MESSAGE_POPUP_EXAM_INDIVIDUAL_BUY','क्या आप वाकई इस परीक्षा को खरीदना चाहते हैं?');
define('TI_HEADING_POPUP_EXAM_INDIVIDUAL_BUY_CONFIRMATION', 'परीक्षा खरीदें पुष्टि!');
define('TI_EXAM_INDIVIDUAL_LAVEL_TOTAL_QUESTIOIN','कुल सवाल');
define('TI_EXAM_INDIVIDUAL_DIFFICULTY_LAVEL_EASY_QUESTION','आसान प्रश्न');
define('TI_EXAM_INDIVIDUAL_DIFFICULTY_LAVEL_MEDIUM_QUESTION','मध्यम प्रश्न');
define('TI_EXAM_INDIVIDUAL_DIFFICULTY_LAVEL_HARD_QUESTION','कठिन प्रश्न');
define('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_USER_RANK','श्रेणी');
define('TI_TOOLTIP_EXAM_BUY_SUBJECT_NAME','विषय नाम');
define('TI_DROPDOWN_CHOOSE_STATE_ZONE','कृपया राज्य / क्षेत्र चुनें');
define('TI_LABEL_CENTER_CENTER_AVATAR','अवतार');
define('TI_INFORMATION_CENTER_AVATAR_LOGO','<span style="color:#ff0000;font-weitht:bold">नोट! </ Span> लोगो का आकार अधिकतम 200px * 200px');


define('TI_MAIN_FORGOT_PASSWORD_SIGN_LINK','साइन इन करें?');
define('TI_MAIN_FORGOT_PASSWORD_RESET_BUTTON','पासवर्ड रीसेट लिंक भेजें');
define('TI_MAIN_FORGOT_PASSWORD_SUBMIT_BUTTON','प्रस्तुत');

###BOOK####

define('TI_MAIN_HEADING_EBOOK','ई-बुक प्रबंधित करें');
define('TI_SUB_HEADING1_EBOOK','ई-बुक शेल्फ');
define('TI_LEFT_MENU_E_BOOKS','ई बुक्स');//16-9
?>