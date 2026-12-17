<?php

class PWElementFaq extends PWElements {

    public function __construct() {
        parent::__construct();
    }

    public static function multi_translation($key) {
        $locale = get_locale();
        $translations_file = __DIR__ . '/../translations/elements/faq.json';

        $translations_data = json_decode(
            file_get_contents($translations_file),
            true
        );


        if (!is_array($translations_data)) {
            return $key;
        }

        if (isset($translations_data[$locale])) {
            $translations_map = $translations_data[$locale];
        } else {
            $translations_map = isset($translations_data['en_US'])
                ? $translations_data['en_US']
                : array();
        }


        if (isset($translations_map[$key])) {
            return $translations_map[$key];
        }


        if (isset($translations_data['en_US'][$key])) {
            return $translations_data['en_US'][$key];
        }

        return $key;
    }

    public static function output($atts) {
        $text_color = 'color: ' .
            self::findColor(
                $atts['text_color_manual_hidden'],
                $atts['text_color'],
                'white'
            ) . '!important;';

        $title_shadow_color = 'box-shadow: 9px 9px 0px -6px ' .
            self::findColor(
                $atts['text_color_manual_hidden'],
                $atts['text_color'],
                'white'
            ) . '!important;';

        $border_color = 'border-bottom: 1px solid ' .
            self::findColor(
                $atts['text_color_manual_hidden'],
                $atts['text_color'],
                'white'
            ) . '!important;';


        $current_host = parse_url(home_url(), PHP_URL_HOST);
        $current_host = strtolower((string) $current_host);


        $current_host = preg_replace('/^www\./i', '', $current_host);

        $b2c_hosts = array(
            'warsawfishingdays.com',
            'campercaravanshow.com',
            'autotuningshow.com',
            'warszawskietargidomowmodulowych.com',
            'animalsdays.eu',
            'outdoorequipmentexpo.com',
            'warsawweddingdays.pl',
            'targimieszkanexpo.com',
            'warsawbookfestival.com',
            'motorcycleshow.pl',
            'huntingexpo.pl',
            'warsawmotorshow.com',
            'fiwe.pl',
        );

        $is_b2c = in_array($current_host, $b2c_hosts, true);

        $q1_answer = self::multi_translation("q1_answer");
        $q2_answer = self::multi_translation("q2_answer");

        $q3_answer = self::multi_translation(
            $is_b2c ? "q3_answer_b2c" : "q3_answer"
        );

        // $q4_answer  = self::multi_translation("q4_answer");
        // $q5_answer  = self::multi_translation("q5_answer");
        $q6_answer  = self::multi_translation("q6_answer");
        $q7_answer  = self::multi_translation("q7_answer");
        $q8_answer  = self::multi_translation("q8_answer");
        $q9_answer  = self::multi_translation("q9_answer");
        $q10_answer = self::multi_translation("q10_answer");
        $q11_answer = self::multi_translation("q11_answer");

        $current_url = trailingslashit(
            home_url(
                add_query_arg(
                    array(),
                    $GLOBALS['wp']->request
                )
            )
        );

        $custom_urls_for_q3_pl = array(
            'https://mr.glasstec.pl/dla-odwiedzajacych/dla-odwiedzajacych-2/',
        );

        $custom_urls_for_q3_en = array(
            'https://mr.glasstec.pl/en/for-visitors-2/',
        );

        if (!$is_b2c) {
            if (in_array($current_url, $custom_urls_for_q3_pl, true)) {
                $q3_answer = 'Zapoznaj się z ofertą biletów: <a href="/bilety/">Bilety</a>';
            }

            if (in_array($current_url, $custom_urls_for_q3_en, true)) {
                $q3_answer = 'See the ticket offer: <a href="/tickets/">Tickets</a>';
            }
        }

        $output = '
            <style>
                .row-parent:has(.pwelement_' . self::$rnd_id . ' #faq) {
                    max-width: 100%;
                    padding: 0 !important;
                }

                .pwelement_' . self::$rnd_id . ' .pwe-faq-wrapper {
                    max-width: 1200px;
                    margin: 0 auto;
                    padding: 36px;
                }

                .pwelement_' . self::$rnd_id . ' .pytanie-odpowiedz {
                    max-width: 750px;
                    ' . $border_color . '
                }

                .pwelement_' . self::$rnd_id . ' .pwe-container-faq h4 {
                    padding: 0 10px 5px 0;
                    ' . $title_shadow_color . '
                }

                .pwelement_' . self::$rnd_id . ' .pytanie::after {
                    content: ">";
                    float: right;
                    top: 50%;
                    transform: rotate(0);
                    transition: transform 200ms ease-out;
                }

                .pwelement_' . self::$rnd_id . ' .active.pytanie::after {
                    transform: rotate(90deg);
                }

                .pwelement_' . self::$rnd_id . ' .pytanie {
                    cursor: pointer;
                }

                .pwelement_' . self::$rnd_id . ' .odpowiedz {
                    padding-top: 0px !important;
                    margin-left: 20px;
                    display: none;
                }

                .pwelement_' . self::$rnd_id . ' #faq :is(.pytanie, .odpowiedz, a, h4) {
                    ' . $text_color . '
                }
            </style>

            <div id="faq" class="pwe-container-faq style-accent-bg pwe-align-left">
                <div class="pwe-faq-wrapper">

                    <div class="heading-text el-text half-block-padding">
                        <h4>' . self::multi_translation("questions") . '</h4>
                    </div>

                    <div class="container-pytan half-block-padding link-text-underline">

                        <div class="pytanie-odpowiedz pytanie-odpowiedz-1">
                            <div class="pytanie half-block-padding">'
                                . self::multi_translation("q1_question") .
                            '</div>
                            <div class="odpowiedz half-block-padding">'
                                . $q1_answer .
                            '</div>
                        </div>

                        <div class="pytanie-odpowiedz pytanie-odpowiedz-2">
                            <div class="pytanie half-block-padding">'
                                . self::multi_translation("q2_question") .
                            '</div>
                            <div class="odpowiedz half-block-padding">'
                                . $q2_answer .
                            '</div>
                        </div>

                        <div class="pytanie-odpowiedz pytanie-odpowiedz-3">
                            <div class="pytanie half-block-padding">'
                                . self::multi_translation("q3_question") .
                            '</div>
                            <div class="odpowiedz half-block-padding">'
                                . $q3_answer .
                            '</div>
                        </div>

                        <div class="pytanie-odpowiedz pytanie-odpowiedz-6">
                            <div class="pytanie half-block-padding">'
                                . self::multi_translation("q6_question") .
                            '</div>
                            <div class="odpowiedz half-block-padding">'
                                . $q6_answer .
                            '</div>
                        </div>

                        <div class="pytanie-odpowiedz pytanie-odpowiedz-7">
                            <div class="pytanie half-block-padding">'
                                . self::multi_translation("q7_question") .
                            '</div>
                            <div class="odpowiedz half-block-padding">'
                                . $q7_answer .
                            '</div>
                        </div>

                        <div class="pytanie-odpowiedz pytanie-odpowiedz-8">
                            <div class="pytanie half-block-padding">'
                                . self::multi_translation("q8_question") .
                            '</div>
                            <div class="odpowiedz half-block-padding">'
                                . $q8_answer .
                            '</div>
                        </div>

                        <div class="pytanie-odpowiedz pytanie-odpowiedz-9">
                            <div class="pytanie half-block-padding">'
                                . self::multi_translation("q9_question") .
                            '</div>
                            <div class="odpowiedz half-block-padding">'
                                . $q9_answer .
                            '</div>
                        </div>

                        <div class="pytanie-odpowiedz pytanie-odpowiedz-10">
                            <div class="pytanie half-block-padding">'
                                . self::multi_translation("q10_question") .
                            '</div>
                            <div class="odpowiedz half-block-padding">'
                                . $q10_answer .
                            '</div>
                        </div>

                        <div class="pytanie-odpowiedz pytanie-odpowiedz-11">
                            <div class="pytanie half-block-padding">'
                                . self::multi_translation("q11_question") .
                            '</div>
                            <div class="odpowiedz half-block-padding">'
                                . $q11_answer .
                            '</div>
                        </div>

                    </div>
                </div>
            </div>

            <script>
                if (document.querySelector(".pwe-container-faq")) {
                    jQuery(function ($) {
                        $(".pytanie").click(function (event) {
                            $(event.target.nextElementSibling).slideToggle();
                            $(event.target).toggleClass("active");
                        });
                    });
                }
            </script>';

        return $output;
    }
}