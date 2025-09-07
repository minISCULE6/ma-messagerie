@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        @include('conversations.users', ['users' => $users])
        <div class="col-md-9">
             <div class="card">
                 <div class="card-header">{{ $user->name }}</div>
                 <div class="card-body conversations">
                    @if($messages->hasMorePages()) <!-- si il existe des messages plus anciènnes -->
                        <div class="text-center">
                            <a href="{{ $messages->nextPageUrl() }}" class="btn btn-light">
                                Voir les messages précédents
                            </a>
                        </div>
                    @endif
                    @foreach (array_reverse($messages->items()) as $sms)
                        <div class="row">
                            <div class="col-md-10 my-2 {{ $sms->from->id !== $user->id ? 'offset-md-2 text-end' : ''}}">
                                <p>
                                    <strong>{{ $sms->from->id !== $user->id ? 'Moi' : $sms->from->name }}</strong> <br>
                                    {!! nl2br(($sms->content)) !!}
                                </p>
                            </div>
                        </div>
                        <hr>
                    @endforeach
                      @if($messages->previousPageUrl()) <!-- si il existe des messages plus récentes -->
                        <div class="text-center">
                            <a href="{{ $messages->previousPageUrl() }}" class="btn btn-light">
                                Voir les messages suivants
                            </a>
                        </div>
                    @endif
                    <form action="" method="post">
                        {{ csrf_field() }}
                        <div class="form-group">
                            <textarea name="content" class="form-control mb-2 @error('content') is-invalid @enderror" placeholder="Ecrivez un message"></textarea>
                             @error('content')
                                <div class="invalid-feedback">{{ $message }}</div>
                             @enderror
                        </div>
                        <button class="btn btn-primary" type="submit">Envoyer</button>
                    </form>
                 </div>
             </div>
        </div>
    </div>
</div>
@endsection