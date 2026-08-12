<?php

require "config.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["customer_name"]);
    $phone = trim($_POST["phone"]);

    if ($name == "" || $phone == "") {

        $message = "من فضلك ادخل الاسم ورقم الهاتف";

    } elseif (!isset($_FILES["stl_file"])) {

        $message = "من فضلك اختر ملف STL";

    } else {

        $file = $_FILES["stl_file"];

        $fileName = basename($file["name"]);

        $fileSize = $file["size"];

        $extension = strtolower(
            pathinfo($fileName, PATHINFO_EXTENSION)
        );


        /* التأكد أن الملف STL */

        if ($extension != "stl") {

            $message = "يسمح فقط بملفات STL";

        }

        /* أقصى حجم 50 MB */

        elseif ($fileSize > 50 * 1024 * 1024) {

            $message = "حجم الملف يجب ألا يتجاوز 50 MB";

        }

        else {

            /*
            إنشاء اسم جديد للملف
            */

            $newFileName =
                time() . "_" .
                uniqid() . "_" .
                $fileName;


            $uploadPath =
                "uploads/" . $newFileName;


            /*
            رفع الملف
            */

            if (move_uploaded_file(
                $file["tmp_name"],
                $uploadPath
            )) {


                /*
                حفظ البيانات في MySQL
                */

                $sql = "
                    INSERT INTO projects
                    (
                        customer_name,
                        phone,
                        file_name,
                        stored_file,
                        file_size
                    )

                    VALUES
                    (
                        ?,
                        ?,
                        ?,
                        ?,
                        ?
                    )
                ";


                $stmt = $conn->prepare($sql);


                $stmt->bind_param(
                    "ssssi",
                    $name,
                    $phone,
                    $fileName,
                    $newFileName,
                    $fileSize
                );


                if ($stmt->execute()) {

                    $message =
                        "تم إرسال المشروع بنجاح ❤️";

                } else {

                    $message =
                        "حدث خطأ أثناء حفظ البيانات";

                }

            } else {

                $message =
                    "حدث خطأ أثناء رفع الملف";

            }

        }

    }

}

?>




