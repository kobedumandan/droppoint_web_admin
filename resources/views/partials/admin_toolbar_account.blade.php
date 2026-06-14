                            <button type="button" class="icon_btn icon_btn--account" aria-label="Account">
                                @if (session('admin_photo_url'))
                                    <span class="admin_profile_avatar admin_profile_avatar--toolbar">
                                        <img src="{{ session('admin_photo_url') }}" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer" />
                                    </span>
                                @else
                                    <svg class="icon_btn__svg" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                @endif
                            </button>
