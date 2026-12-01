@extends('layouts.app')

@section('title', __('privacy.title'))
@section('meta_description', __('page.seo_description_privacy'))

@section('content')
    <section class="section-y !pt-10 lg:!pt-16">
        <div class="container-grid max-w-6xl">
            <header class="mb-8 lg:mb-10 animate-fade-up text-center">
                <h1 class="mb-2">{{ __('privacy.title') }}</h1>
                <p class="text-muted">{{ __('privacy.effective') }}</p>
            </header>

            <article class="animate-fade-up-delay static-article rounded-2xl border border-[#e2e8f0] bg-white p-6 shadow-sm sm:p-10">
                <div class="static-toc">
                    <p>{{ __('privacy.toc_title') }}</p>
                    <ul>
                        <li><a href="#privacy-s1">{{ __('privacy.s1.title') }}</a></li>
                        <li><a href="#privacy-s2">{{ __('privacy.s2.title') }}</a></li>
                        <li><a href="#privacy-s3">{{ __('privacy.s3.title') }}</a></li>
                        <li><a href="#privacy-s4">{{ __('privacy.s4.title') }}</a></li>
                        <li><a href="#privacy-s5">{{ __('privacy.s5.title') }}</a></li>
                        <li><a href="#privacy-s6">{{ __('privacy.s6.title') }}</a></li>
                        <li><a href="#privacy-s7">{{ __('privacy.s7.title') }}</a></li>
                        <li><a href="#privacy-s8">{{ __('privacy.s8.title') }}</a></li>
                        <li><a href="#cookies">{{ __('privacy.s9.title') }}</a></li>
                        <li><a href="#privacy-s10">{{ __('privacy.s10.title') }}</a></li>
                    </ul>
                </div>

                <h2 id="privacy-s1" class="static-h2 scroll-mt-28">{{ __('privacy.s1.title') }}</h2>
                <p class="static-p">
                    {{ __('privacy.s1.text_pre') }}
                    <a class="static-link" href="mailto:{{ __('privacy.s1.email') }}">{{ __('privacy.s1.email') }}</a>
                    {{ __('privacy.s1.text_post') }}
                </p>

                <h2 id="privacy-s2" class="static-h2 scroll-mt-28">{{ __('privacy.s2.title') }}</h2>
                <div class="static-table">
                    <table>
                        <thead>
                            <tr>
                                <th>{{ __('privacy.table.h1') }}</th>
                                <th>{{ __('privacy.table.h2') }}</th>
                                <th>{{ __('privacy.table.h3') }}</th>
                                <th>{{ __('privacy.table.h4') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>{{ __('privacy.table.r1_c1') }}</td>
                                <td>{{ __('privacy.table.r1_c2') }}</td>
                                <td>{{ __('privacy.table.r1_c3') }}</td>
                                <td>{{ __('privacy.table.r1_c4') }}</td>
                            </tr>
                            <tr>
                                <td>{{ __('privacy.table.r2_c1') }}</td>
                                <td>{{ __('privacy.table.r2_c2') }}</td>
                                <td>{{ __('privacy.table.r2_c3') }}</td>
                                <td>{{ __('privacy.table.r2_c4') }}</td>
                            </tr>
                            <tr>
                                <td>{{ __('privacy.table.r3_c1') }}</td>
                                <td>{{ __('privacy.table.r3_c2') }}</td>
                                <td>{{ __('privacy.table.r3_c3') }}</td>
                                <td>{{ __('privacy.table.r3_c4') }}</td>
                            </tr>
                            <tr>
                                <td>{{ __('privacy.table.r4_c1') }}</td>
                                <td>{{ __('privacy.table.r4_c2') }}</td>
                                <td>{{ __('privacy.table.r4_c3') }}</td>
                                <td>{{ __('privacy.table.r4_c4') }}</td>
                            </tr>
                            <tr>
                                <td>{{ __('privacy.table.r5_c1') }}</td>
                                <td>{{ __('privacy.table.r5_c2') }}</td>
                                <td>{{ __('privacy.table.r5_c3') }}</td>
                                <td>{{ __('privacy.table.r5_c4') }}</td>
                            </tr>
                            <tr>
                                <td>{{ __('privacy.table.r6_c1') }}</td>
                                <td>{{ __('privacy.table.r6_c2') }}</td>
                                <td>{{ __('privacy.table.r6_c3') }}</td>
                                <td>{{ __('privacy.table.r6_c4') }}</td>
                            </tr>
                            <tr>
                                <td>{{ __('privacy.table.r7_c1') }}</td>
                                <td>{{ __('privacy.table.r7_c2') }}</td>
                                <td>{{ __('privacy.table.r7_c3') }}</td>
                                <td>{{ __('privacy.table.r7_c4') }}</td>
                            </tr>
                            <tr>
                                <td>{{ __('privacy.table.r8_c1') }}</td>
                                <td>{{ __('privacy.table.r8_c2') }}</td>
                                <td>{{ __('privacy.table.r8_c3') }}</td>
                                <td>{{ __('privacy.table.r8_c4') }}</td>
                            </tr>
                            <tr>
                                <td>{{ __('privacy.table.r9_c1') }}</td>
                                <td>{{ __('privacy.table.r9_c2') }}</td>
                                <td>{{ __('privacy.table.r9_c3') }}</td>
                                <td>{{ __('privacy.table.r9_c4') }}</td>
                            </tr>
                            <tr>
                                <td>{{ __('privacy.table.r10_c1') }}</td>
                                <td>{{ __('privacy.table.r10_c2') }}</td>
                                <td>{{ __('privacy.table.r10_c3') }}</td>
                                <td>{{ __('privacy.table.r10_c4') }}</td>
                            </tr>
                            <tr>
                                <td>{{ __('privacy.table.r11_c1') }}</td>
                                <td>{{ __('privacy.table.r11_c2') }}</td>
                                <td>{{ __('privacy.table.r11_c3') }}</td>
                                <td>{{ __('privacy.table.r11_c4') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <p class="static-p">{{ __('privacy.s2.note') }}</p>

                <h2 id="privacy-s3" class="static-h2 scroll-mt-28">{{ __('privacy.s3.title') }}</h2>
                <p class="static-p">{{ __('privacy.s3.text') }}</p>

                <h2 id="privacy-s4" class="static-h2 scroll-mt-28">{{ __('privacy.s4.title') }}</h2>
                <p class="static-p">{{ __('privacy.s4.intro') }}</p>
                <ul class="static-list">
                    <li>{{ __('privacy.s4.i1') }}</li>
                    <li>{{ __('privacy.s4.i2') }}</li>
                    <li>{{ __('privacy.s4.i3') }}</li>
                    <li>{{ __('privacy.s4.i4') }}</li>
                    <li>{{ __('privacy.s4.i5') }}</li>
                    <li>{{ __('privacy.s4.i6') }}</li>
                </ul>

                <h2 id="privacy-s5" class="static-h2 scroll-mt-28">{{ __('privacy.s5.title') }}</h2>
                <p class="static-p">{{ __('privacy.s5.text') }}</p>

                <h2 id="privacy-s6" class="static-h2 scroll-mt-28">{{ __('privacy.s6.title') }}</h2>
                <p class="static-p">{{ __('privacy.s6.text') }}</p>

                <h2 id="privacy-s7" class="static-h2 scroll-mt-28">{{ __('privacy.s7.title') }}</h2>
                <p class="static-p">{{ __('privacy.s7.text') }}</p>
                <p class="static-p">
                    {{ __('privacy.s7.complaint_pre') }}
                    <a class="static-link" href="https://uodo.gov.pl" target="_blank" rel="noopener">{{ __('privacy.s7.complaint_link') }}</a>
                    {{ __('privacy.s7.complaint_post') }}
                </p>

                <h2 id="privacy-s8" class="static-h2 scroll-mt-28">{{ __('privacy.s8.title') }}</h2>
                <p class="static-p">{{ __('privacy.s8.text') }}</p>

                <h2 id="cookies" class="static-h2 scroll-mt-28">{{ __('privacy.s9.title') }}</h2>
                <p class="static-p">{{ __('privacy.s9.text') }}</p>
                <div class="static-table">
                    <table>
                        <thead>
                            <tr>
                                <th>{{ __('privacy.cookies.h1') }}</th>
                                <th>{{ __('privacy.cookies.h2') }}</th>
                                <th>{{ __('privacy.cookies.h3') }}</th>
                                <th>{{ __('privacy.cookies.h4') }}</th>
                                <th>{{ __('privacy.cookies.h5') }}</th>
                                <th>{{ __('privacy.cookies.h6') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>{{ __('privacy.cookies.c1_c1') }}</td>
                                <td>{{ __('privacy.cookies.c1_c2') }}</td>
                                <td>{{ __('privacy.cookies.c1_c3') }}</td>
                                <td>{{ __('privacy.cookies.c1_c4') }}</td>
                                <td>{{ __('privacy.cookies.c1_c5') }}</td>
                                <td>{{ __('privacy.cookies.c1_c6') }}</td>
                            </tr>
                            <tr>
                                <td>{{ __('privacy.cookies.c2_c1') }}</td>
                                <td>{{ __('privacy.cookies.c2_c2') }}</td>
                                <td>{{ __('privacy.cookies.c2_c3') }}</td>
                                <td>{{ __('privacy.cookies.c2_c4') }}</td>
                                <td>{{ __('privacy.cookies.c2_c5') }}</td>
                                <td>{{ __('privacy.cookies.c2_c6') }}</td>
                            </tr>
                            <tr>
                                <td>{{ __('privacy.cookies.c3_c1') }}</td>
                                <td>{{ __('privacy.cookies.c3_c2') }}</td>
                                <td>{{ __('privacy.cookies.c3_c3') }}</td>
                                <td>{{ __('privacy.cookies.c3_c4') }}</td>
                                <td>{{ __('privacy.cookies.c3_c5') }}</td>
                                <td>{{ __('privacy.cookies.c3_c6') }}</td>
                            </tr>
                            <tr>
                                <td>{{ __('privacy.cookies.c4_c1') }}</td>
                                <td>{{ __('privacy.cookies.c4_c2') }}</td>
                                <td>{{ __('privacy.cookies.c4_c3') }}</td>
                                <td>{{ __('privacy.cookies.c4_c4') }}</td>
                                <td>{{ __('privacy.cookies.c4_c5') }}</td>
                                <td>{{ __('privacy.cookies.c4_c6') }}</td>
                            </tr>
                            <tr>
                                <td>{{ __('privacy.cookies.c5_c1') }}</td>
                                <td>{{ __('privacy.cookies.c5_c2') }}</td>
                                <td>{{ __('privacy.cookies.c5_c3') }}</td>
                                <td>{{ __('privacy.cookies.c5_c4') }}</td>
                                <td>{{ __('privacy.cookies.c5_c5') }}</td>
                                <td>{{ __('privacy.cookies.c5_c6') }}</td>
                            </tr>
                            <tr>
                                <td>{{ __('privacy.cookies.c6_c1') }}</td>
                                <td>{{ __('privacy.cookies.c6_c2') }}</td>
                                <td>{{ __('privacy.cookies.c6_c3') }}</td>
                                <td>{{ __('privacy.cookies.c6_c4') }}</td>
                                <td>{{ __('privacy.cookies.c6_c5') }}</td>
                                <td>{{ __('privacy.cookies.c6_c6') }}</td>
                            </tr>
                            <tr>
                                <td>{{ __('privacy.cookies.c7_c1') }}</td>
                                <td>{{ __('privacy.cookies.c7_c2') }}</td>
                                <td>{{ __('privacy.cookies.c7_c3') }}</td>
                                <td>{{ __('privacy.cookies.c7_c4') }}</td>
                                <td>{{ __('privacy.cookies.c7_c5') }}</td>
                                <td>{{ __('privacy.cookies.c7_c6') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <p class="static-p">{{ __('privacy.s9.table_note') }}</p>

                <h2 id="privacy-s10" class="static-h2 scroll-mt-28">{{ __('privacy.s10.title') }}</h2>
                <p class="static-p">{{ __('privacy.s10.text') }}</p>
            </article>
        </div>
    </section>
@endsection
