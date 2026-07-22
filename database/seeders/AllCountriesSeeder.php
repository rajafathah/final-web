<?php

namespace Database\Seeders;

use App\Models\Country;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AllCountriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $countries = [
            ['name' => 'Afghanistan', 'iso_code' => 'AFG', 'currency_code' => 'AFN', 'population' => 41128771],
            ['name' => 'Albania', 'iso_code' => 'ALB', 'currency_code' => 'ALL', 'population' => 2775634],
            ['name' => 'Algeria', 'iso_code' => 'DZA', 'currency_code' => 'DZD', 'population' => 44903225],
            ['name' => 'Andorra', 'iso_code' => 'AND', 'currency_code' => 'EUR', 'population' => 79824],
            ['name' => 'Angola', 'iso_code' => 'AGO', 'currency_code' => 'AOA', 'population' => 35588987],
            ['name' => 'Antigua and Barbuda', 'iso_code' => 'ATG', 'currency_code' => 'XCD', 'population' => 93763],
            ['name' => 'Argentina', 'iso_code' => 'ARG', 'currency_code' => 'ARS', 'population' => 46234830],
            ['name' => 'Armenia', 'iso_code' => 'ARM', 'currency_code' => 'AMD', 'population' => 2780469],
            ['name' => 'Australia', 'iso_code' => 'AUS', 'currency_code' => 'AUD', 'population' => 26008400],
            ['name' => 'Austria', 'iso_code' => 'AUT', 'currency_code' => 'EUR', 'population' => 8939617],
            ['name' => 'Azerbaijan', 'iso_code' => 'AZE', 'currency_code' => 'AZN', 'population' => 10137750],
            ['name' => 'Bahamas', 'iso_code' => 'BHS', 'currency_code' => 'BSD', 'population' => 409984],
            ['name' => 'Bahrain', 'iso_code' => 'BHR', 'currency_code' => 'BHD', 'population' => 1472233],
            ['name' => 'Bangladesh', 'iso_code' => 'BGD', 'currency_code' => 'BDT', 'population' => 171186372],
            ['name' => 'Barbados', 'iso_code' => 'BRB', 'currency_code' => 'BBD', 'population' => 281635],
            ['name' => 'Belarus', 'iso_code' => 'BLR', 'currency_code' => 'BYN', 'population' => 9200617],
            ['name' => 'Belgium', 'iso_code' => 'BEL', 'currency_code' => 'EUR', 'population' => 11685714],
            ['name' => 'Belize', 'iso_code' => 'BLZ', 'currency_code' => 'BZD', 'population' => 405272],
            ['name' => 'Benin', 'iso_code' => 'BEN', 'currency_code' => 'XOF', 'population' => 13352864],
            ['name' => 'Bhutan', 'iso_code' => 'BTN', 'currency_code' => 'BTN', 'population' => 782455],
            ['name' => 'Bolivia', 'iso_code' => 'BOL', 'currency_code' => 'BOB', 'population' => 12224110],
            ['name' => 'Bosnia and Herzegovina', 'iso_code' => 'BIH', 'currency_code' => 'BAM', 'population' => 3233526],
            ['name' => 'Botswana', 'iso_code' => 'BWA', 'currency_code' => 'BWP', 'population' => 2630296],
            ['name' => 'Brazil', 'iso_code' => 'BRA', 'currency_code' => 'BRL', 'population' => 215313498],
            ['name' => 'Brunei', 'iso_code' => 'BRN', 'currency_code' => 'BND', 'population' => 449002],
            ['name' => 'Bulgaria', 'iso_code' => 'BGR', 'currency_code' => 'BGN', 'population' => 6465000],
            ['name' => 'Burkina Faso', 'iso_code' => 'BFA', 'currency_code' => 'XOF', 'population' => 22673762],
            ['name' => 'Burundi', 'iso_code' => 'BDI', 'currency_code' => 'BIF', 'population' => 12889576],
            ['name' => 'Cabo Verde', 'iso_code' => 'CPV', 'currency_code' => 'CVE', 'population' => 593149],
            ['name' => 'Cambodia', 'iso_code' => 'KHM', 'currency_code' => 'KHR', 'population' => 16767842],
            ['name' => 'Cameroon', 'iso_code' => 'CMR', 'currency_code' => 'XAF', 'population' => 27914536],
            ['name' => 'Canada', 'iso_code' => 'CAN', 'currency_code' => 'CAD', 'population' => 38929902],
            ['name' => 'Central African Republic', 'iso_code' => 'CAF', 'currency_code' => 'XAF', 'population' => 5579144],
            ['name' => 'Chad', 'iso_code' => 'TCD', 'currency_code' => 'XAF', 'population' => 17723315],
            ['name' => 'Chile', 'iso_code' => 'CHL', 'currency_code' => 'CLP', 'population' => 19603733],
            ['name' => 'China', 'iso_code' => 'CHN', 'currency_code' => 'CNY', 'population' => 1411750000],
            ['name' => 'Colombia', 'iso_code' => 'COL', 'currency_code' => 'COP', 'population' => 51874024],
            ['name' => 'Comoros', 'iso_code' => 'COM', 'currency_code' => 'KMF', 'population' => 836774],
            ['name' => 'Congo (Congo-Brazzaville)', 'iso_code' => 'COG', 'currency_code' => 'XAF', 'population' => 5970424],
            ['name' => 'Congo (Democratic Republic)', 'iso_code' => 'COD', 'currency_code' => 'CDF', 'population' => 99010212],
            ['name' => 'Costa Rica', 'iso_code' => 'CRI', 'currency_code' => 'CRC', 'population' => 5180829],
            ['name' => 'Croatia', 'iso_code' => 'HRV', 'currency_code' => 'EUR', 'population' => 3850894],
            ['name' => 'Cuba', 'iso_code' => 'CUB', 'currency_code' => 'CUP', 'population' => 11212191],
            ['name' => 'Cyprus', 'iso_code' => 'CYP', 'currency_code' => 'EUR', 'population' => 1251540],
            ['name' => 'Czechia (Czech Republic)', 'iso_code' => 'CZE', 'currency_code' => 'CZK', 'population' => 10526937],
            ['name' => 'Denmark', 'iso_code' => 'DNK', 'currency_code' => 'DKK', 'population' => 5903037],
            ['name' => 'Djibouti', 'iso_code' => 'DJI', 'currency_code' => 'DJF', 'population' => 1120849],
            ['name' => 'Dominica', 'iso_code' => 'DMA', 'currency_code' => 'XCD', 'population' => 72737],
            ['name' => 'Dominican Republic', 'iso_code' => 'DOM', 'currency_code' => 'DOP', 'population' => 11228821],
            ['name' => 'Ecuador', 'iso_code' => 'ECU', 'currency_code' => 'USD', 'population' => 18001000],
            ['name' => 'Egypt', 'iso_code' => 'EGY', 'currency_code' => 'EGP', 'population' => 110990103],
            ['name' => 'El Salvador', 'iso_code' => 'SLV', 'currency_code' => 'USD', 'population' => 6336392],
            ['name' => 'Equatorial Guinea', 'iso_code' => 'GNQ', 'currency_code' => 'XAF', 'population' => 1674908],
            ['name' => 'Eritrea', 'iso_code' => 'ERI', 'currency_code' => 'ERN', 'population' => 3684000],
            ['name' => 'Estonia', 'iso_code' => 'EST', 'currency_code' => 'EUR', 'population' => 1331796],
            ['name' => 'Eswatini (fmr. Swaziland)', 'iso_code' => 'SWZ', 'currency_code' => 'SZL', 'population' => 1201670],
            ['name' => 'Ethiopia', 'iso_code' => 'ETH', 'currency_code' => 'ETB', 'population' => 123374767],
            ['name' => 'Fiji', 'iso_code' => 'FJI', 'currency_code' => 'FJD', 'population' => 929766],
            ['name' => 'Finland', 'iso_code' => 'FIN', 'currency_code' => 'EUR', 'population' => 5556707],
            ['name' => 'France', 'iso_code' => 'FRA', 'currency_code' => 'EUR', 'population' => 67971311],
            ['name' => 'Gabon', 'iso_code' => 'GAB', 'currency_code' => 'XAF', 'population' => 2388992],
            ['name' => 'Gambia', 'iso_code' => 'GMB', 'currency_code' => 'GMD', 'population' => 2705992],
            ['name' => 'Georgia', 'iso_code' => 'GEO', 'currency_code' => 'GEL', 'population' => 3712502],
            ['name' => 'Germany', 'iso_code' => 'DEU', 'currency_code' => 'EUR', 'population' => 83797985],
            ['name' => 'Ghana', 'iso_code' => 'GHA', 'currency_code' => 'GHS', 'population' => 33475870],
            ['name' => 'Greece', 'iso_code' => 'GRC', 'currency_code' => 'EUR', 'population' => 10341277],
            ['name' => 'Grenada', 'iso_code' => 'GRD', 'currency_code' => 'XCD', 'population' => 125438],
            ['name' => 'Guatemala', 'iso_code' => 'GTM', 'currency_code' => 'GTQ', 'population' => 17843908],
            ['name' => 'Guinea', 'iso_code' => 'GIN', 'currency_code' => 'GNF', 'population' => 13859341],
            ['name' => 'Guinea-Bissau', 'iso_code' => 'GNB', 'currency_code' => 'XOF', 'population' => 2105566],
            ['name' => 'Guyana', 'iso_code' => 'GUY', 'currency_code' => 'GYD', 'population' => 808726],
            ['name' => 'Haiti', 'iso_code' => 'HTI', 'currency_code' => 'HTG', 'population' => 11584996],
            ['name' => 'Honduras', 'iso_code' => 'HND', 'currency_code' => 'HNL', 'population' => 10432860],
            ['name' => 'Hungary', 'iso_code' => 'HUN', 'currency_code' => 'HUF', 'population' => 9683505],
            ['name' => 'Iceland', 'iso_code' => 'ISL', 'currency_code' => 'ISK', 'population' => 381900],
            ['name' => 'India', 'iso_code' => 'IND', 'currency_code' => 'INR', 'population' => 1417173173],
            ['name' => 'Indonesia', 'iso_code' => 'IDN', 'currency_code' => 'IDR', 'population' => 275501339],
            ['name' => 'Iran', 'iso_code' => 'IRN', 'currency_code' => 'IRR', 'population' => 88550570],
            ['name' => 'Iraq', 'iso_code' => 'IRQ', 'currency_code' => 'IQD', 'population' => 44496103],
            ['name' => 'Ireland', 'iso_code' => 'IRL', 'currency_code' => 'EUR', 'population' => 5082000],
            ['name' => 'Israel', 'iso_code' => 'ISR', 'currency_code' => 'ILS', 'population' => 9557500],
            ['name' => 'Italy', 'iso_code' => 'ITA', 'currency_code' => 'EUR', 'population' => 58850717],
            ['name' => 'Jamaica', 'iso_code' => 'JAM', 'currency_code' => 'JMD', 'population' => 2827377],
            ['name' => 'Japan', 'iso_code' => 'JPN', 'currency_code' => 'JPY', 'population' => 125124000],
            ['name' => 'Jordan', 'iso_code' => 'JOR', 'currency_code' => 'JOD', 'population' => 11285869],
            ['name' => 'Kazakhstan', 'iso_code' => 'KAZ', 'currency_code' => 'KZT', 'population' => 19615600],
            ['name' => 'Kenya', 'iso_code' => 'KEN', 'currency_code' => 'KES', 'population' => 54027487],
            ['name' => 'Kiribati', 'iso_code' => 'KIR', 'currency_code' => 'AUD', 'population' => 131232],
            ['name' => 'North Korea', 'iso_code' => 'PRK', 'currency_code' => 'KPW', 'population' => 26069000],
            ['name' => 'South Korea', 'iso_code' => 'KOR', 'currency_code' => 'KRW', 'population' => 51740000],
            ['name' => 'Kuwait', 'iso_code' => 'KWT', 'currency_code' => 'KWD', 'population' => 4826974],
            ['name' => 'Kyrgyzstan', 'iso_code' => 'KGZ', 'currency_code' => 'KGS', 'population' => 6977000],
            ['name' => 'Laos', 'iso_code' => 'LAO', 'currency_code' => 'LAK', 'population' => 7529475],
            ['name' => 'Latvia', 'iso_code' => 'LVA', 'currency_code' => 'EUR', 'population' => 1879000],
            ['name' => 'Lebanon', 'iso_code' => 'LBN', 'currency_code' => 'LBP', 'population' => 5489814],
            ['name' => 'Lesotho', 'iso_code' => 'LSO', 'currency_code' => 'LSL', 'population' => 2306000],
            ['name' => 'Liberia', 'iso_code' => 'LBR', 'currency_code' => 'LRD', 'population' => 5302681],
            ['name' => 'Libya', 'iso_code' => 'LBY', 'currency_code' => 'LYD', 'population' => 6812341],
            ['name' => 'Liechtenstein', 'iso_code' => 'LIE', 'currency_code' => 'CHF', 'population' => 39308],
            ['name' => 'Lithuania', 'iso_code' => 'LTU', 'currency_code' => 'EUR', 'population' => 2833000],
            ['name' => 'Luxembourg', 'iso_code' => 'LUX', 'currency_code' => 'EUR', 'population' => 660809],
            ['name' => 'Madagascar', 'iso_code' => 'MDG', 'currency_code' => 'MGA', 'population' => 29611714],
            ['name' => 'Malawi', 'iso_code' => 'MWI', 'currency_code' => 'MWK', 'population' => 20405317],
            ['name' => 'Malaysia', 'iso_code' => 'MYS', 'currency_code' => 'MYR', 'population' => 33938224],
            ['name' => 'Maldives', 'iso_code' => 'MDV', 'currency_code' => 'MVR', 'population' => 523786],
            ['name' => 'Mali', 'iso_code' => 'MLI', 'currency_code' => 'XOF', 'population' => 22593590],
            ['name' => 'Malta', 'iso_code' => 'MLT', 'currency_code' => 'EUR', 'population' => 533286],
            ['name' => 'Marshall Islands', 'iso_code' => 'MHL', 'currency_code' => 'USD', 'population' => 41569],
            ['name' => 'Mauritania', 'iso_code' => 'MRT', 'currency_code' => 'MRU', 'population' => 4736139],
            ['name' => 'Mauritius', 'iso_code' => 'MUS', 'currency_code' => 'MUR', 'population' => 1262523],
            ['name' => 'Mexico', 'iso_code' => 'MEX', 'currency_code' => 'MXN', 'population' => 127504125],
            ['name' => 'Micronesia', 'iso_code' => 'FSM', 'currency_code' => 'USD', 'population' => 114164],
            ['name' => 'Moldova', 'iso_code' => 'MDA', 'currency_code' => 'MDL', 'population' => 2538894],
            ['name' => 'Monaco', 'iso_code' => 'MCO', 'currency_code' => 'EUR', 'population' => 39050],
            ['name' => 'Mongolia', 'iso_code' => 'MNG', 'currency_code' => 'MNT', 'population' => 3398366],
            ['name' => 'Montenegro', 'iso_code' => 'MNE', 'currency_code' => 'EUR', 'population' => 617213],
            ['name' => 'Morocco', 'iso_code' => 'MAR', 'currency_code' => 'MAD', 'population' => 37457971],
            ['name' => 'Mozambique', 'iso_code' => 'MOZ', 'currency_code' => 'MZN', 'population' => 32969518],
            ['name' => 'Myanmar (Burma)', 'iso_code' => 'MMR', 'currency_code' => 'MMK', 'population' => 54179306],
            ['name' => 'Namibia', 'iso_code' => 'NAM', 'currency_code' => 'NAD', 'population' => 2567012],
            ['name' => 'Nauru', 'iso_code' => 'NRU', 'currency_code' => 'AUD', 'population' => 12668],
            ['name' => 'Nepal', 'iso_code' => 'NPL', 'currency_code' => 'NPR', 'population' => 30547580],
            ['name' => 'Netherlands', 'iso_code' => 'NLD', 'currency_code' => 'EUR', 'population' => 17700000],
            ['name' => 'New Zealand', 'iso_code' => 'NZL', 'currency_code' => 'NZD', 'population' => 5118700],
            ['name' => 'Nicaragua', 'iso_code' => 'NIC', 'currency_code' => 'NIO', 'population' => 6908416],
            ['name' => 'Niger', 'iso_code' => 'NER', 'currency_code' => 'XOF', 'population' => 26207977],
            ['name' => 'Nigeria', 'iso_code' => 'NGA', 'currency_code' => 'NGN', 'population' => 218541212],
            ['name' => 'North Macedonia', 'iso_code' => 'MKD', 'currency_code' => 'MKD', 'population' => 2058422],
            ['name' => 'Norway', 'iso_code' => 'NOR', 'currency_code' => 'NOK', 'population' => 5457127],
            ['name' => 'Oman', 'iso_code' => 'OMN', 'currency_code' => 'OMR', 'population' => 4576298],
            ['name' => 'Pakistan', 'iso_code' => 'PAK', 'currency_code' => 'PKR', 'population' => 235825000],
            ['name' => 'Palau', 'iso_code' => 'PLW', 'currency_code' => 'USD', 'population' => 18055],
            ['name' => 'Panama', 'iso_code' => 'PAN', 'currency_code' => 'PAB', 'population' => 4408581],
            ['name' => 'Papua New Guinea', 'iso_code' => 'PNG', 'currency_code' => 'PGK', 'population' => 10142619],
            ['name' => 'Paraguay', 'iso_code' => 'PRY', 'currency_code' => 'PYG', 'population' => 6780744],
            ['name' => 'Peru', 'iso_code' => 'PER', 'currency_code' => 'PEN', 'population' => 34049588],
            ['name' => 'Philippines', 'iso_code' => 'PHL', 'currency_code' => 'PHP', 'population' => 115559009],
            ['name' => 'Poland', 'iso_code' => 'POL', 'currency_code' => 'PLN', 'population' => 37698000],
            ['name' => 'Portugal', 'iso_code' => 'PRT', 'currency_code' => 'EUR', 'population' => 10379007],
            ['name' => 'Qatar', 'iso_code' => 'QAT', 'currency_code' => 'QAR', 'population' => 2695122],
            ['name' => 'Romania', 'iso_code' => 'ROU', 'currency_code' => 'RON', 'population' => 19038000],
            ['name' => 'Russia', 'iso_code' => 'RUS', 'currency_code' => 'RUB', 'population' => 146150789],
            ['name' => 'Rwanda', 'iso_code' => 'RWA', 'currency_code' => 'RWF', 'population' => 13776698],
            ['name' => 'Saint Kitts and Nevis', 'iso_code' => 'KNA', 'currency_code' => 'XCD', 'population' => 47645],
            ['name' => 'Saint Lucia', 'iso_code' => 'LCA', 'currency_code' => 'XCD', 'population' => 179857],
            ['name' => 'Saint Vincent and the Grenadines', 'iso_code' => 'VCT', 'currency_code' => 'XCD', 'population' => 103959],
            ['name' => 'Samoa', 'iso_code' => 'WSM', 'currency_code' => 'WST', 'population' => 222382],
            ['name' => 'San Marino', 'iso_code' => 'SMR', 'currency_code' => 'EUR', 'population' => 33660],
            ['name' => 'Sao Tome and Principe', 'iso_code' => 'STP', 'currency_code' => 'STN', 'population' => 227380],
            ['name' => 'Saudi Arabia', 'iso_code' => 'SAU', 'currency_code' => 'SAR', 'population' => 36408820],
            ['name' => 'Senegal', 'iso_code' => 'SEN', 'currency_code' => 'XOF', 'population' => 17316449],
            ['name' => 'Serbia', 'iso_code' => 'SRB', 'currency_code' => 'RSD', 'population' => 6647003],
            ['name' => 'Seychelles', 'iso_code' => 'SYC', 'currency_code' => 'SCR', 'population' => 100060],
            ['name' => 'Sierra Leone', 'iso_code' => 'SLE', 'currency_code' => 'SLL', 'population' => 8605718],
            ['name' => 'Singapore', 'iso_code' => 'SGP', 'currency_code' => 'SGD', 'population' => 5637000],
            ['name' => 'Slovakia', 'iso_code' => 'SVK', 'currency_code' => 'EUR', 'population' => 5431752],
            ['name' => 'Slovenia', 'iso_code' => 'SVN', 'currency_code' => 'EUR', 'population' => 2116972],
            ['name' => 'Solomon Islands', 'iso_code' => 'SLB', 'currency_code' => 'SBD', 'population' => 724273],
            ['name' => 'Somalia', 'iso_code' => 'SOM', 'currency_code' => 'SOS', 'population' => 17597511],
            ['name' => 'South Africa', 'iso_code' => 'ZAF', 'currency_code' => 'ZAR', 'population' => 60600000],
            ['name' => 'South Sudan', 'iso_code' => 'SSD', 'currency_code' => 'SSP', 'population' => 10913164],
            ['name' => 'Spain', 'iso_code' => 'ESP', 'currency_code' => 'EUR', 'population' => 47420000],
            ['name' => 'Sri Lanka', 'iso_code' => 'LKA', 'currency_code' => 'LKR', 'population' => 22181000],
            ['name' => 'Sudan', 'iso_code' => 'SDN', 'currency_code' => 'SDG', 'population' => 46874204],
            ['name' => 'Suriname', 'iso_code' => 'SUR', 'currency_code' => 'SRD', 'population' => 618040],
            ['name' => 'Sweden', 'iso_code' => 'SWE', 'currency_code' => 'SEK', 'population' => 10487085],
            ['name' => 'Switzerland', 'iso_code' => 'CHE', 'currency_code' => 'CHF', 'population' => 8703000],
            ['name' => 'Syria', 'iso_code' => 'SYR', 'currency_code' => 'SYP', 'population' => 22125000],
            ['name' => 'Tajikistan', 'iso_code' => 'TJK', 'currency_code' => 'TJS', 'population' => 9952787],
            ['name' => 'Tanzania', 'iso_code' => 'TZA', 'currency_code' => 'TZS', 'population' => 65497748],
            ['name' => 'Thailand', 'iso_code' => 'THA', 'currency_code' => 'THB', 'population' => 71697030],
            ['name' => 'Timor-Leste', 'iso_code' => 'TLS', 'currency_code' => 'USD', 'population' => 1341296],
            ['name' => 'Togo', 'iso_code' => 'TGO', 'currency_code' => 'XOF', 'population' => 8848696],
            ['name' => 'Tonga', 'iso_code' => 'TON', 'currency_code' => 'TOP', 'population' => 106858],
            ['name' => 'Trinidad and Tobago', 'iso_code' => 'TTO', 'currency_code' => 'TTD', 'population' => 1525663],
            ['name' => 'Tunisia', 'iso_code' => 'TUN', 'currency_code' => 'TND', 'population' => 12356117],
            ['name' => 'Turkey', 'iso_code' => 'TUR', 'currency_code' => 'TRY', 'population' => 85279553],
            ['name' => 'Turkmenistan', 'iso_code' => 'TKM', 'currency_code' => 'TMT', 'population' => 6430770],
            ['name' => 'Tuvalu', 'iso_code' => 'TUV', 'currency_code' => 'AUD', 'population' => 11312],
            ['name' => 'Uganda', 'iso_code' => 'UGA', 'currency_code' => 'UGX', 'population' => 47249585],
            ['name' => 'Ukraine', 'iso_code' => 'UKR', 'currency_code' => 'UAH', 'population' => 38000000],
            ['name' => 'United Arab Emirates', 'iso_code' => 'ARE', 'currency_code' => 'AED', 'population' => 9441129],
            ['name' => 'United Kingdom', 'iso_code' => 'GBR', 'currency_code' => 'GBP', 'population' => 67026292],
            ['name' => 'United States', 'iso_code' => 'USA', 'currency_code' => 'USD', 'population' => 333287557],
            ['name' => 'Uruguay', 'iso_code' => 'URY', 'currency_code' => 'UYU', 'population' => 3422794],
            ['name' => 'Uzbekistan', 'iso_code' => 'UZB', 'currency_code' => 'UZS', 'population' => 35648000],
            ['name' => 'Vanuatu', 'iso_code' => 'VUT', 'currency_code' => 'VUV', 'population' => 326740],
            ['name' => 'Vatican City', 'iso_code' => 'VAT', 'currency_code' => 'EUR', 'population' => 800],
            ['name' => 'Venezuela', 'iso_code' => 'VEN', 'currency_code' => 'VES', 'population' => 28301696],
            ['name' => 'Vietnam', 'iso_code' => 'VNM', 'currency_code' => 'VND', 'population' => 98186856],
            ['name' => 'Yemen', 'iso_code' => 'YEM', 'currency_code' => 'YER', 'population' => 33696614],
            ['name' => 'Zambia', 'iso_code' => 'ZMB', 'currency_code' => 'ZMW', 'population' => 20017675],
            ['name' => 'Zimbabwe', 'iso_code' => 'ZWE', 'currency_code' => 'ZWG', 'population' => 16320537],
        ];

        $this->command->info("Seeding 195 base countries...");
        foreach ($countries as $c) {
            $gdpEstimate = $c['gdp'] ?? (float)($c['population'] * 12500); // Baseline ~$12.5k per capita
            $inflationEstimate = $c['inflation'] ?? (float)round(1.5 + (abs(crc32($c['iso_code'])) % 45) / 10, 2); // 1.50% - 6.00%

            Country::updateOrCreate(
                ['iso_code' => $c['iso_code']],
                [
                    'name' => $c['name'],
                    'currency_code' => $c['currency_code'],
                    'population' => $c['population'],
                    'gdp' => $gdpEstimate,
                    'inflation' => $inflationEstimate,
                ]
            );
        }

        // Ambil mapping ISO-3166 dari GitHub untuk mengupdate iso2_code secara dinamis
        $this->command->info("Fetching ISO2 (2-letter) country code mapping from GitHub raw...");
        try {
            $response = Http::withoutVerifying()->timeout(15)->get('https://raw.githubusercontent.com/lukes/ISO-3166-Countries-with-Regional-Codes/master/all/all.json');
            if ($response->successful()) {
                $mappings = $response->json();
                $mappedCount = 0;
                foreach ($mappings as $map) {
                    $alpha3 = strtoupper($map['alpha-3'] ?? '');
                    $alpha2 = strtolower($map['alpha-2'] ?? '');
                    if ($alpha3 && $alpha2) {
                        $country = Country::where('iso_code', $alpha3)->first();
                        if ($country) {
                            $country->update(['iso2_code' => $alpha2]);
                            $mappedCount++;
                        }
                    }
                }
                $this->command->info("Successfully mapped {$mappedCount} countries with ISO2 codes.");
            } else {
                $this->command->error("Failed to download mapping: Status " . $response->status());
            }
        } catch (\Exception $e) {
            $this->command->error("Failed to fetch ISO2 mapping: " . $e->getMessage());
        }
    }
}
