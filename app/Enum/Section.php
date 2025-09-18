<?php

namespace App\Enum;

enum Section: string
{
    case HERO_SECTION = 'hero_section';
    case CREATE_RESUME = 'create_resume';
    case COVER_LETTER = 'cover_letter';
    case INTERVIEW = 'interview';
    case JOB_MATCH = 'job_match';
    case LINKEDIN_PROFILE = 'linkedin_profile';
    case LOGIN_SECTION_CONTENT = 'login_section_content';

    // public static function getHome()
    // {
    //     return [
    //         self::HOME_BANNER->value => ['item' => 1, 'type' => 'first'],
    //         self::ABOUT_US->value => ['item' => 1, 'type' => 'first'],
    //         self::ABOUT_US_ITEMS->value => ['item' => 4, 'type' => 'get'],
    //     ];
    // }

    // public static function getSales()
    // {
    //     return [
    //         self::PROPERTY_SALES->value => ['item' => 1, 'type' => 'first'],
    //         self::CUSTOMER_SATISFACTION->value => ['item' => 1, 'type' => 'first'],
    //         self::PROPERTY_TRANSACTION->value => ['item' => 1, 'type' => 'first'],
    //         self::PRICE_REDUCE->value => ['item' => 1, 'type' => 'first'],
    //         self::ABOUT_US_WELCOME_TEXT->value => ['item' => 1, 'type' => 'first'],
    //         self::OUR_MISSION->value => ['item' => 1, 'type' => 'first'],
    //         self::OUR_VISION->value => ['item' => 1, 'type' => 'first'],
    //         self::CORE_VALUES->value => ['item' => 1, 'type' => 'first'],
    //     ];
    // }
    // public static function getWhyChoose(){
    //     return [
    //         self::WHY_CHOOSE->value => ['item' => 1, 'type' => 'first'],
    //         self::WHY_CHOOSE_ITEMS->value => ['item' => 3, 'type' => 'get'],
    //     ];
    // }
    // public static function getReadyToMake(){
    //     return [
    //         self::READY_TO_MAKE->value => ['item' => 1, 'type' => 'first'],
    //     ];
    // }
}
