@section('title', 'Purchase Plant')
@extends('layouts.customer-sidebar')

@section('content')

<div class = "bg-[#F7F8FA] w-full min-h-screen h-fit flex flex-col items-center justify-center">
    <div class = "w-[90%] h-[90%] bg-white rounded-t-2xl rounded-b-lg shadow-custom-shadow border my-8">
        <div class = "buy-plant-header w-full bg-[#D6E9DA] h-1/4 rounded-t-2xl py-8">
            <div class="flex font-poppins justify-center items-center h-full">
                <div id = "step-payment" class="flex flex-col ">
                    <h1 class = "text-black/60 text-xs font-medium">STEP 1</h1>
                    <div class = "h-[60px] w-[60px] bg-[#5CB85C] rounded-full relative flex justify-center items-center">
                        <img src="{{ asset('img/step-check.svg') }}" class="" alt="">       
                    </div>
                    <h1 class = "text-black text-sm font-semibold">Payment</h1>

                </div>
                <hr class="border-t border-[#5CB85C]/80 border-8 w-[18%] mr-1">
                <div id = "step-pick" class="flex flex-col relative">
                    <h1 class = "text-black/60 text-xs font-medium">STEP 2</h1>
                    <div class = "step-check h-[60px] w-[60px] bg-white rounded-full relative flex justify-center items-center">
                        <img id = "step-2" src="{{ asset('img/pick-grower.svg') }}" class="" alt="">
                    </div>
                    <h1 class = "text-black text-sm font-semibold absolute bottom-0 min-w-[150px]">Pick a Tree-Grower</h1>
                    <h1 class = "text-black text-sm font-semibold opacity-0">Payment</h1>

                </div>
                <hr id = "step-2-line" class="border-t border-[#5CB85C]/20 border-8 w-[18%] mr-1">

                <div id = "step-planting" class="flex flex-col ">
                    <h1 class = "text-black/60 text-xs font-medium">STEP 3</h1>
                    <div class = "h-[60px] w-[60px] bg-white border-[3.2px] border-[#5CB85C] rounded-full relative flex justify-center items-center">
                        <svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M13.4595 12.0999L13.6179 12.2382L27.7612 26.3799C27.9466 26.5651 28.0857 26.7913 28.1672 27.0404C28.2487 27.2894 28.2704 27.5541 28.2305 27.813C28.1905 28.072 28.0901 28.3179 27.9373 28.5308C27.7845 28.7436 27.5837 28.9175 27.3512 29.0382L27.1579 29.1216L9.84952 35.4999C6.59619 36.6999 3.42786 33.6416 4.41619 30.3932L4.49952 30.1499L10.8762 12.8416C10.9605 12.6123 11.0942 12.4043 11.2677 12.2324C11.4413 12.0606 11.6506 11.9289 11.8807 11.8469C12.1108 11.7648 12.3561 11.7344 12.5992 11.7576C12.8424 11.7809 13.0775 11.8574 13.2879 11.9816L13.4595 12.0999ZM13.1029 16.4366L7.62786 31.3032C7.57695 31.4415 7.56365 31.5909 7.58929 31.736C7.61494 31.8812 7.67861 32.0169 7.77383 32.1294C7.86905 32.2419 7.9924 32.3271 8.1313 32.3764C8.27021 32.4257 8.4197 32.4372 8.56452 32.4099L8.69785 32.3716L23.5612 26.8949L13.1029 16.4366ZM28.5112 19.3399C30.0295 19.4199 32.1112 19.7399 33.9212 20.8266C34.2881 21.0441 34.5577 21.394 34.6744 21.8044C34.791 22.2147 34.7459 22.6541 34.5484 23.0321C34.3508 23.4102 34.0158 23.6981 33.6123 23.8366C33.2088 23.9751 32.7676 23.9536 32.3795 23.7766L32.2062 23.6849C31.0695 23.0016 29.6162 22.7349 28.3362 22.6682C27.8087 22.6391 27.28 22.6413 26.7529 22.6749L26.2262 22.7266C25.7914 22.7827 25.352 22.6652 25.0033 22.3997C24.6545 22.1341 24.4243 21.7418 24.3627 21.3078C24.3011 20.8738 24.413 20.4329 24.6742 20.0808C24.9353 19.7287 25.3246 19.4936 25.7579 19.4266C26.6707 19.3088 27.5927 19.2792 28.5112 19.3382M31.8862 14.6949C32.3108 14.6958 32.7191 14.8587 33.0277 15.1505C33.3363 15.4422 33.5219 15.8408 33.5465 16.2647C33.5712 16.6887 33.4331 17.106 33.1605 17.4316C32.8878 17.7572 32.5012 17.9664 32.0795 18.0166L31.8862 18.0282H30.7062C30.2815 18.0273 29.8732 17.8644 29.5647 17.5726C29.2561 17.2809 29.0705 16.8823 29.0458 16.4584C29.0212 16.0345 29.1592 15.6171 29.4319 15.2915C29.7045 14.9659 30.0912 14.7567 30.5129 14.7066L30.7062 14.6949H31.8862ZM26.5829 13.4166C26.8698 13.7035 27.0422 14.0854 27.0677 14.4904C27.0931 14.8955 26.9699 15.2959 26.7212 15.6166L26.5829 15.7732L24.8162 17.5416C24.517 17.8436 24.1136 18.0199 23.6886 18.0344C23.2636 18.0488 22.8492 17.9002 22.5302 17.6191C22.2112 17.338 22.0117 16.9456 21.9725 16.5222C21.9333 16.0988 22.0575 15.6764 22.3195 15.3416L22.4579 15.1849L24.2245 13.4182C24.3793 13.2633 24.5631 13.1403 24.7655 13.0565C24.9678 12.9726 25.1847 12.9294 25.4037 12.9294C25.6227 12.9294 25.8396 12.9726 26.0419 13.0565C26.2443 13.1403 26.4281 13.2616 26.5829 13.4166ZM22.2712 4.64156C23.0179 6.88489 22.6179 9.34156 22.1512 11.0582C21.8719 12.1288 21.4866 13.169 21.0012 14.1632C20.8038 14.5588 20.4574 14.8598 20.0381 15C19.6188 15.1402 19.161 15.1081 18.7654 14.9107C18.3697 14.7134 18.0687 14.3669 17.9285 13.9476C17.7884 13.5283 17.8205 13.0705 18.0179 12.6749C18.4056 11.8764 18.7127 11.0411 18.9345 10.1816C19.3129 8.79489 19.5029 7.28989 19.2112 6.05656L19.1095 5.69656C19.0369 5.48812 19.0064 5.26733 19.0198 5.04701C19.0332 4.82669 19.0902 4.61123 19.1875 4.41312C19.2849 4.21501 19.4206 4.03822 19.5868 3.89299C19.753 3.74777 19.9464 3.63701 20.1558 3.56714C20.3652 3.49727 20.5864 3.46969 20.8065 3.486C21.0266 3.50231 21.2413 3.56218 21.4381 3.66213C21.6349 3.76209 21.8099 3.90014 21.9529 4.06827C22.0959 4.2364 22.2041 4.43127 22.2712 4.64156ZM31.2962 8.70489C31.6086 9.01744 31.7842 9.44128 31.7842 9.88322C31.7842 10.3252 31.6086 10.749 31.2962 11.0616L30.1179 12.2399C29.9641 12.3991 29.7802 12.526 29.5769 12.6134C29.3735 12.7007 29.1548 12.7467 28.9335 12.7486C28.7122 12.7506 28.4928 12.7084 28.2879 12.6246C28.0831 12.5408 27.897 12.417 27.7405 12.2605C27.584 12.1041 27.4603 11.918 27.3765 11.7131C27.2927 11.5083 27.2505 11.2889 27.2524 11.0676C27.2544 10.8463 27.3003 10.6276 27.3877 10.4242C27.475 10.2209 27.602 10.037 27.7612 9.88322L28.9395 8.70489C29.2521 8.39244 29.6759 8.21691 30.1179 8.21691C30.5598 8.21691 30.9836 8.39244 31.2962 8.70489Z" fill="#5CB85C"/>
                        </svg>

                    </div>
                    <h1 class = "text-black text-sm font-semibold">Planting</h1>

                </div>

                <!-- <div id = "step-pick-tree-grower" class="flex flex-col"></div>
                <div id = "step-planting" class="flex flex-col"></div> -->
            </div>

        </div>
        <div class = "buy-plant-body bg-white h-[75%] w-full  rounded-b-lg font-poppins py-8 px-8 flex flex-col justify-center">
            <h1 class = "text-[#454545] font-semibold text-lg my-6 grid place-items-center">Please choose your Tree-Grower</h1>
            <div class = "flex w-full flex-wrap items-start justify-center gap-x-4">

            @forelse($planters as $planter)
                <div class="choose-planter-card cursor-pointer hover:bg-[#F1F1F1] bg-white hover:border-black/50 hover:border border flex sm:flex-col flex-row justify-center items-center sm:pb-4 mt-3 sm:mt shadow-custom-shadow rounded-lg font-poppins max-sm:bg-white h-fit max-w-[248px] max-sm:p-4">
                    <img src="{{ asset('img/tree-grower.svg') }}" class="hidden sm:block sm:w-[145px] sm:h-[145px]" alt="">
                    <div class="flex w-full h-full">
                        <img src="{{ asset('img/mobile-tree-grower.svg') }}" class="sm:hidden max-sm:w-[80px] max-sm:h-[80px]" alt="">
                        <div class="card-content flex flex-col items-start justify-center sm:items-center h-full w-full sm:px-5 gap-0.5 relative">
                            <h1 class="text-sm sm:text-lg font-semibold max-sm:pl-1">{{$planter->first_name}} {{$planter->last_name}}</h1>
                            <div class="flex items-center justify-start w-full">
                                <img src="{{ asset('img/Pin-Icon.svg') }}" class="group-hover:animate-bounce mr-2 self-start sm:pt-1 pl-[1px] sm:pl-1 max-sm:w-4 max-sm:h-4" alt="">
                                <h1 class="location text-[10px] sm:text-sm font-normal">{{ $planter->address }}</h1>
                            </div>
                            <div class="flex items-center ml-2.5 justify-start w-full">
                                <img src="{{ asset('img/mdi_person-outline.svg') }}" class="group-hover:animate-bounce mr-2 self-start max-sm:w-4 max-sm:h-4" alt="">
                                <h1 class="planter-name tree-type location text-[10px] sm:text-sm font-normal">{{ $planter->association ?? 'No Association' }}</h1>
                            </div>
                            <button class="sm:hidden absolute top-0 right-6">
                                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <rect width="20" height="20" rx="10" fill="white" />
                                    <rect x="0.5" y="0.5" width="19" height="19" rx="9.5" stroke="black" stroke-opacity="0.5" />
                                    <g clip-path="url(#clip0_2419_5501)">
                                        <path d="M13 5.5C13.5304 5.5 14.0391 5.71071 14.4142 6.08579C14.7893 6.46086 15 6.96957 15 7.5V11.5C15 12.0304 14.7893 12.5391 14.4142 12.9142C14.0391 13.2893 13.5304 13.5 13 13.5H10.638L8.257 14.9285C8.18529 14.9715 8.10394 14.9959 8.02039 14.9993C7.93683 15.0028 7.85374 14.9853 7.77873 14.9483C7.70371 14.9113 7.63917 14.8561 7.591 14.7878C7.54283 14.7194 7.51257 14.6401 7.503 14.557L7.5 14.5V13.5H7C6.48688 13.5 5.99339 13.3028 5.62159 12.9491C5.2498 12.5955 5.02816 12.1125 5.0025 11.6L5 11.5V7.5C5 6.96957 5.21071 6.46086 5.58579 6.08579C5.96086 5.71071 6.46957 5.5 7 5.5H13ZM11 10H8C7.86739 10 7.74021 10.0527 7.64645 10.1464C7.55268 10.2402 7.5 10.3674 7.5 10.5C7.5 10.6326 7.55268 10.7598 7.64645 10.8536C7.74021 10.9473 7.86739 11 8 11H11C11.1326 11 11.2598 10.9473 11.3536 10.8536C11.4473 10.7598 11.5 10.6326 11.5 10.5C11.5 10.3674 11.4473 10.2402 11.3536 10.1464C11.2598 10.0527 11.1326 10 11 10ZM12 8H8C7.86739 8 7.74021 8.05268 7.64645 8.14645C7.55268 8.24021 7.5 8.36739 7.5 8.5C7.5 8.63261 7.55268 8.75979 7.64645 8.85355C7.74021 8.94732 7.86739 9 8 9H12C12.1326 9 12.2598 8.94732 12.3536 8.85355C12.4473 8.75979 12.5 8.63261 12.5 8.5C12.5 8.36739 12.4473 8.24021 12.3536 8.14645C12.2598 8.05268 12.1326 8 12 8Z" fill="black" />
                                    </g>
                                    <defs>
                                        <clipPath id="clip0_2419_5501">
                                            <rect width="12" height="12" fill="white" transform="translate(4 4)" />
                                        </clipPath>
                                    </defs>
                                </svg>
                            </button>
                            <button class="sm:hidden absolute top-0 right-0">
                                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <rect width="20" height="20" rx="10" fill="white" />
                                    <rect x="0.5" y="0.5" width="19" height="19" rx="9.5" stroke="black" stroke-opacity="0.5" />
                                    <g clip-path="url(#clip0_2419_5507)">
                                        <path d="M12.155 15.6701C11.7045 15.5907 11.1003 15.3161 10.246 14.6195C9.20747 13.77 8.42127 13.0162 7.47662 11.6708C6.56623 10.3715 6.15452 9.56164 5.64334 8.05927C5.0657 6.36288 5.35359 5.57782 5.57671 5.25994C5.84268 4.87988 6.17118 4.68244 6.58267 4.50154C6.81593 4.40141 7.05793 4.32298 7.30558 4.26726C7.33041 4.26141 7.35355 4.25573 7.37421 4.25057C7.49754 4.21924 7.68437 4.17198 7.88899 4.29374C8.02564 4.37447 8.13646 4.50992 8.30535 4.74794C8.65181 5.23551 9.06249 6.25774 9.19415 6.74742C9.28233 7.07735 9.34079 7.29519 9.30121 7.52096C9.25461 7.78525 9.08573 7.96561 8.8856 8.15713C8.84808 8.19312 8.81112 8.22729 8.77528 8.26048C8.55893 8.46032 8.50862 8.52023 8.51301 8.64381C8.52228 8.89224 8.78048 9.67245 9.30031 10.4131C9.82014 11.1538 10.4487 11.6354 10.68 11.729C10.7995 11.7774 10.8746 11.7493 11.1449 11.6094C11.1837 11.5893 11.2235 11.5685 11.265 11.548C11.5433 11.4083 11.7605 11.3131 12.0185 11.3586L12.0199 11.3589C12.2445 11.3985 12.4196 11.5298 12.7098 11.7466C13.0883 12.0294 13.9374 12.7625 14.2795 13.2557C14.446 13.4954 14.5359 13.6455 14.5653 13.8013C14.6096 14.036 14.501 14.1946 14.4296 14.301C14.4177 14.3186 14.4045 14.338 14.3905 14.3595C14.2527 14.5727 14.0957 14.7726 13.9212 14.957C13.6112 15.2807 13.3125 15.521 12.8634 15.641C12.6325 15.7043 12.3903 15.7142 12.155 15.6701Z" fill="black" />
                                    </g>
                                    <defs>
                                        <clipPath id="clip0_2419_5507">
                                            <rect width="12" height="12" fill="white" transform="translate(5.08398 3) rotate(10)" />
                                        </clipPath>
                                    </defs>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
                @empty
            <div class="flex justify-center items-center w-full h-full">
                <h1 class="text-lg font-semibold">No tree growers found.</h1>
            </div>
        @endforelse

            </div>

            <a href = "/plant/purchase/{{ $tree->id }}/hooray" class = "rounded-xl text-white bg-textGreen hover:bg-textGreen/90 text-lg font-semibold py-2 px-8 my-16 w-fit self-center">Proceed to Planting</a>
        </div>
    </div>


</div>
@endsection

<script>
document.addEventListener('DOMContentLoaded', function () {
    const cards = document.querySelectorAll('.choose-planter-card');
    const stepCheck = document.querySelector('.step-check');
    const stepCheckImg = stepCheck.querySelector('img');
    const step2Line = document.querySelector('#step-2-line');

    cards.forEach(card => {
        card.addEventListener('click', () => {
            // Reset all cards to default background and border
            cards.forEach(c => {
                c.style.backgroundColor = '#FFFFFF';
                c.classList.remove('border-black');
            });

            // Set the clicked card to light gray and add border
            card.style.backgroundColor = '#F1F1F1';
            card.classList.add('border-black');

            // Change the step-check background to green and update the image
            stepCheck.style.backgroundColor = '#5CB85C'; // Green background
            stepCheckImg.src = "{{ asset('img/step-check.svg') }}"; // Change the image
            step2Line.style.backgroundColor = '#75c276';
        });
    });
});

</script>