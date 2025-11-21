<!--exercice 1 -->  
SELECT * FROM `STUDENT`;
<!--exercice 2-->
SELECT `lastname`,`firsname` FROM STUDENT;
<!--exercice 3-->
SELECT* FROM STUDENT WHERE `birthday`<"2000-09-29";
<!--exercice 4-->
SELECT `lastname` FROM STUDENT ORDER BY `lastname` ASC;
<!--exercice 5-->
SELECT * FROM STUDENT LIMIT 2;