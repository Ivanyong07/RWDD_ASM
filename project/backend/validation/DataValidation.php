<?php

function validateEmail($email)
{
    if (empty($email)) {
        return "Email is required";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return "Invalid Email";
    }
    return null;
}

function validatePassword($password)
{
    if (empty($password)) {
        return "Password is required";
    }

    if (strlen($password) < 8) {
        return "Password must be at least 8 characters";
    }

    return null;
}

function validateAge($age)
{
    if ($age === "" || !ctype_digit((string)$age)) {
        return "Age must be a number";
    }

    if ((int)$age < 18 || (int)$age > 100) {
        return "Age must be between 18 and 100";
    }

    return null;
}

function validateTpNumber($tp_number)
{
    if (!preg_match('/^TP[0-9]{6}$/', $tp_number)) {
        return "TP number must start with TP followed by 6 digits (example: TP012345)";
    }

    return null;
}
