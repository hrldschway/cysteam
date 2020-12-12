<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static ADVERTISING_AND_PROMOTIONS()
 * @method static static AMORTIZATIONS()
 * @method static static BAD_DEBTS()
 * @method static static CHARITABLE_CONTRIBUTIONS()
 * @method static static COMMISSIONS()
 * @method static static COMMUNICATION_LIGHT_AND_WATER()
 * @method static static DEPLETION()
 * @method static static DEPRECIATION()
 * @method static static DIRECTOR_FEES()
 * @method static static FRINGE_BENEFITS()
 * @method static static FUEL_OIL_LUBRICANTS()
 * @method static INSURANCE()
 * @method static static INTEREST()
 * @method static static JANITORIAL_AND_MESSENGERIAL_SERVICES()
 * @method static static LOSSES()
 * @method static static MANAGEMENT_AND_CONSULTANCY_FEE()
 * @method static static MISCELLANEOUS_EXPENSE()
 * @method static static OFFICE_SUPPLIES()
 * @method static static OTHER_SERVICES()
 * @method static static PROFESSIONAL_FEES()
 * @method static static RENTAL()
 * @method static static REPAIRS_AND_MAINTENANCE_LABOR()
 * @method static static REPAIRS_AND_MAINTENANCE_MATERIALS_SUPPLIES()
 * @method static static REPRESENTATION_AND_ENTERTAINMENT()
 * @method static static RESEARCH_AND_DEVELOPMENT()
 * @method static static ROYALTIES()
 * @method static static SALARIES_AND_ALLOWANCES()
 * @method static static SECURITY_SERVICES()
 * @method static static SSS_GSIS_PHILHEALTH_HDMF_AND_OTHER_CONTRIBUTIONS()
 * @method static static TAXES_AND_LICENSES()
 * @method static static TOLLING_FEES()
 * @method static static TRAINING_AND_SEMINARS()
 * @method static static TRANSPORTATION_AND_TRAVEL()
 * @method static static OTHERS_CASE_TO_CASE()
 */
final class ExpenseCategory extends Enum
{
    const ADVERTISING_AND_PROMOTIONS = 'Advertising and Promotions';
    const AMORTIZATIONS = 'Amortizations';
    const BAD_DEBTS = 'Bad Debts';
    const CHARITABLE_CONTRIBUTIONS = 'Charitable Contributions';
    const COMMISSIONS = 'Commissions';
    const COMMUNICATION_LIGHT_AND_WATER = 'Communication, Light and Water';
    const DEPLETION = 'Depletion';
    const DEPRECIATION = 'Depreciation';
    const DIRECTOR_FEES = 'Director’s Fees';
    const FRINGE_BENEFITS = 'Fringe Benefits';
    const FUEL_OIL_LUBRICANTS = 'Fuel, Oil and Lubcricants';
    const INSURANCE = 'Insurance';
    const INTEREST = 'Interest';
    const JANITORIAL_AND_MESSENGERIAL_SERVICES = 'Janitorial and Messengerial Services';
    const LOSSES = 'Losses';
    const MANAGEMENT_AND_CONSULTANCY_FEE = 'Management and Consultancy Fee';
    const MISCELLANEOUS_EXPENSE = 'Miscellaneous Expense';
    const OFFICE_SUPPLIES = 'Office Supplies';
    const OTHER_SERVICES = 'Other Services';
    const PROFESSIONAL_FEES = 'Professional Fees';
    const RENTAL = 'Rental';
    const REPAIRS_AND_MAINTENANCE_LABOR = 'Repairs and Maintenance-Labor';
    const REPAIRS_AND_MAINTENANCE_MATERIALS_SUPPLIES = 'Repairs and Maintenance-Materials/Supplies';
    const REPRESENTATION_AND_ENTERTAINMENT = 'Representation and Entertainment';
    const RESEARCH_AND_DEVELOPMENT = 'Research and Development';
    const ROYALTIES = 'Royalties';
    const SALARIES_AND_ALLOWANCES = 'Salaries and Allowances';
    const SECURITY_SERVICES = 'Security Services';
    const SSS_GSIS_PHILHEALTH_HDMF_AND_OTHER_CONTRIBUTIONS = 'SSS, GSIS, Philhealth, HDMF and Other Contributions';
    const TAXES_AND_LICENSES  = 'Taxes and Licenses';
    const TOLLING_FEES = 'Tolling Fees';
    const TRAINING_AND_SEMINARS = 'Training and Seminars';
    const TRANSPORTATION_AND_TRAVEL = 'Transportation and Travel';
    const OTHERS_CASE_TO_CASE = 'Others (Case to case)';
}
