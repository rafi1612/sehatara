@if($u->avatar)
<span class="uav {{ !empty($kecil) ? 'uav-kecil' : '' }}"><img src="{{ url('media/'.$u->avatar) }}" alt=""></span>
@else
<span class="uav {{ !empty($kecil) ? 'uav-kecil' : '' }}">{{ strtoupper(mb_substr($u->name, 0, 1)) }}</span>
@endif
