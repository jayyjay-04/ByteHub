@extends('layouts.dashboard')

@section('page-title', 'Forum Moderation')

@section('content')


    <x-alert-error />

    <x-alert-success />


    <div class="h-[calc(100vh-120px)] flex flex-col gap-4 overflow-y-auto overflow-x-hidden pr-2">


        <!-- HEADER -->

        <div class="flex-shrink-0">

            <h1 class="text-3xl font-bold text-gray-900">

                Forum Moderation

            </h1>


            <p class="mt-1 text-gray-500">

                Review reported forum content and take appropriate actions.

            </p>

        </div>




        <!-- TABS -->

        @include('admin.forums.partials.moderation-tabs')





        <!-- REPORT LIST -->


        <div class="flex-shrink-0 space-y-4">


            @forelse($reports as $report)
                @include('admin.forums.partials.report-card', [
                    'report' => $report,
                ])


            @empty


                <div class="rounded-xl border border-dashed bg-white py-12 text-center text-gray-500">


                    No reports found.


                </div>
            @endforelse



        </div>



    </div>



    @include('admin.forums.partials.report-details-modal')


@endsection
