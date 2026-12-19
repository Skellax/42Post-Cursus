

<?php 

enum MyExceptionCase {
    case InvalidMethod;
    case InvalidProperty;
    case NotFound;
    case Unauthorized;
    case Forbidden;
}

class MyException extends Exception { 
    public function __construct(private MyExceptionCase $case, string $message = "") {
        match ($case) {
            MyExceptionCase::InvalidMethod => parent::__construct("Bad Request - Invalid Method : " . $message, 400),
            MyExceptionCase::InvalidProperty => parent::__construct("Invalid property : " . $message, 400),
            MyExceptionCase::NotFound => parent::__construct("Not found : " . $message, 404),
            MyExceptionCase::Unauthorized => parent::__construct("Unauthorized : " . $message, 401),
            MyExceptionCase::Forbidden => parent::__construct("Forbidden : " . $message, 403),
        };
    }
}