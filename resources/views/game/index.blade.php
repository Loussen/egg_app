@extends('layouts.app')

@section('title', 'Egg Clicker Game')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="text-center mb-4">
            <h2>Click on the eggs to break them and earn coins!</h2>
            <p class="text-muted">Each egg requires different amounts of clicks. Premium eggs need ads to unlock!</p>
        </div>
    </div>
</div>

<div class="row">
    @foreach($eggs as $egg)
        @php
            $userEgg = $userEggs->get($egg->id);
            $isUnlocked = $userEgg ? $userEgg->is_unlocked : false;
            $isBroken = $userEgg ? $userEgg->is_broken : false;
            $currentClicks = $userEgg ? $userEgg->current_clicks : 0;
            $progress = $userEgg ? min(100, ($currentClicks / $egg->required_clicks) * 100) : 0;
        @endphp
        
        <div class="col-12 col-md-6 col-lg-4 mb-4">
            <div class="egg-card">
                <div class="text-center">
                    <h4 class="mb-3">{{ $egg->name }}</h4>
                    
                    @if($userEgg && $isUnlocked)
                        <div class="egg-container mb-3" 
                             onclick="clickEgg({{ $userEgg->id }})"
                             data-user-egg-id="{{ $userEgg->id }}">
                            <div class="egg-image {{ $isBroken ? 'egg-broken' : '' }}">
                                @if($isBroken)
                                    <i class="fas fa-check"></i>
                                @else
                                    <i class="fas fa-egg"></i>
                                @endif
                            </div>
                        </div>
                        
                        @if(!$isBroken)
                            <div class="progress mb-2">
                                <div class="progress-bar" 
                                     style="width: {{ $progress }}%"
                                     data-current="{{ $currentClicks }}"
                                     data-required="{{ $egg->required_clicks }}">
                                </div>
                            </div>
                            <small class="text-muted">
                                {{ $currentClicks }} / {{ $egg->required_clicks }} clicks
                            </small>
                        @else
                            <div class="alert alert-success mb-2">
                                <i class="fas fa-check-circle"></i> Broken! Earned {{ $egg->coin_reward }} coins
                            </div>
                        @endif
                    @else
                        <div class="egg-container mb-3 egg-locked">
                            <div class="egg-image">
                                <i class="fas fa-lock"></i>
                            </div>
                        </div>
                        
                        @if($egg->is_premium)
                            <button class="btn unlock-btn w-100 mb-2" 
                                    onclick="unlockEgg({{ $egg->id }})">
                                <i class="fas fa-video"></i> Watch Ad to Unlock
                            </button>
                        @else
                            <div class="alert alert-info mb-2">
                                <i class="fas fa-info-circle"></i> Complete previous egg to unlock
                            </div>
                        @endif
                    @endif
                    
                    <div class="mt-3">
                        <p class="mb-1"><strong>Reward:</strong> {{ $egg->coin_reward }} coins</p>
                        <p class="mb-1"><strong>Clicks needed:</strong> {{ $egg->required_clicks }}</p>
                        @if($egg->description)
                            <p class="text-muted small">{{ $egg->description }}</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection

@section('scripts')
<script>
    let clickCooldown = false;
    
    async function clickEgg(userEggId) {
        if (clickCooldown) return;
        
        clickCooldown = true;
        const eggContainer = document.querySelector(`[data-user-egg-id="${userEggId}"]`);
        const progressBar = eggContainer.parentElement.querySelector('.progress-bar');
        
        try {
            const response = await fetch('/api/click-egg', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    user_egg_id: userEggId
                })
            });
            
            const data = await response.json();
            
            if (response.ok) {
                // Update progress bar
                const progress = (data.current_clicks / data.required_clicks) * 100;
                progressBar.style.width = progress + '%';
                
                // Update click counter
                const clickText = eggContainer.parentElement.querySelector('small');
                if (clickText) {
                    clickText.textContent = `${data.current_clicks} / ${data.required_clicks} clicks`;
                }
                
                // Check if egg is broken
                if (data.is_broken) {
                    eggContainer.querySelector('.egg-image').classList.add('egg-broken');
                    eggContainer.querySelector('.egg-image').innerHTML = '<i class="fas fa-check"></i>';
                    
                    // Show success message
                    showNotification(data.message);
                    
                    // Update coins
                    updateCoins(data.user_coins);
                    
                    // Replace click counter with success message
                    const successAlert = `
                        <div class="alert alert-success mb-2">
                            <i class="fas fa-check-circle"></i> Broken! Earned ${data.coins_earned} coins
                        </div>
                    `;
                    clickText.parentElement.innerHTML = successAlert;
                }
                
                // Add click animation
                eggContainer.style.transform = 'scale(0.95)';
                setTimeout(() => {
                    eggContainer.style.transform = 'scale(1.05)';
                    setTimeout(() => {
                        eggContainer.style.transform = 'scale(1)';
                    }, 100);
                }, 100);
                
            } else {
                showNotification(data.error || 'Something went wrong');
            }
            
        } catch (error) {
            console.error('Error:', error);
            showNotification('Network error occurred');
        } finally {
            setTimeout(() => {
                clickCooldown = false;
            }, 200);
        }
    }
    
    async function unlockEgg(eggId) {
        try {
            const response = await fetch('/game/unlock-egg', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    egg_id: eggId
                })
            });
            
            const data = await response.json();
            
            if (response.ok) {
                showNotification('Egg unlocked! You can now click it.');
                // Reload page to show updated state
                setTimeout(() => {
                    location.reload();
                }, 1000);
            } else {
                showNotification(data.error || 'Failed to unlock egg');
            }
            
        } catch (error) {
            console.error('Error:', error);
            showNotification('Network error occurred');
        }
    }
</script>
@endsection
