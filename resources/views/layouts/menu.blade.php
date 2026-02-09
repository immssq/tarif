<li class="{{ Request::is('pages*') ? 'active' : '' }}">
    <a href="{!! route('pages.index') !!}"><i class="ion ion-"></i><span>Pages</span></a>
</li>

<li class="{{ Request::is('apps*') ? 'active' : '' }}">
    <a href="{!! route('apps.index') !!}"><i class="ion ion-"></i><span>Apps</span></a>
</li>

<li class="{{ Request::is('news*') ? 'active' : '' }}">
    <a href="{!! route('news.index') !!}"><i class="ion ion-"></i><span>News</span></a>
</li>

<li class="{{ Request::is('menus*') ? 'active' : '' }}">
    <a href="{!! route('menus.index') !!}"><i class="ion ion-"></i><span>Menus</span></a>
</li>

<li class="{{ Request::is('promotions*') ? 'active' : '' }}">
    <a href="{!! route('promotions.index') !!}"><i class="ion ion-"></i><span>Promotions</span></a>
</li>

<li class="{{ Request::is('infos*') ? 'active' : '' }}">
    <a href="{!! route('infos.index') !!}"><i class="ion ion-"></i><span>Infos</span></a>
</li>

<li class="{{ Request::is('seputars*') ? 'active' : '' }}">
    <a href="{!! route('seputars.index') !!}"><i class="ion ion-"></i><span>Seputars</span></a>
</li>

