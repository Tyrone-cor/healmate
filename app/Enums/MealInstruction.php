<?php

namespace App\Enums;

enum MealInstruction: string
{
    case BeforeMeal = 'before_meal';
    case AfterMeal = 'after_meal';
    case WithMeal = 'with_meal';
    case NoInstruction = 'no_instruction';
}
