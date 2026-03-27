@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{asset('css/category.css')}}">
<!-- ここでcategory.cssを呼び込んでいる -->
@endsection

@section('content')
<div class="category__alert">
    @if (session('message'))
    <div class="category__alert--success">
        {{session('message')}}
    </div>
    @endif
    @if ($errors->any())
    <div class="category__alert--danger">
        <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif
</div>
<!-- 全体の枠 -->
<div class="category__content">
    <!-- その中の作成フォーム -->
    <form class="create-form" action="/categories" method="post">
        @csrf
        <!-- この部分は無くても問題はないかもしれないが、Cssを与える際に必要なのかも -->
        <div class="create-form__item">
            <!-- フォーム入力部分inputなので入力できる(テキストタイプ) -->
            <input class="create-form__item-input" type="text" name="name" value="{{old('name')}}">
        </div>
        <!-- スタイルを与えたいのでdivクラスで命名している -->
        <div class="create-form__button">
            <!-- ボタンタグ(submit)になっているので送信ボタンとなる -->
            <button class="create-form_button-submit" type="submit">作成</button>
            <!-- この部分で１つ目の入力部分は完了してくるが横並びになっている感じではないので後でCssを適用して横並びにする可能性がある -->
        </div>
    </form>
    <!-- 更新と削除部分の枠 -->
    <div class="category-table">
        <!-- カテゴリーテーブルとして中の部分をクラス分けしている -->
        <table class="category-table__inner">
            <!-- テーブル内の行をクラスとして分けている。ちなみにtrとはテーブルロウ(行)のこと-->
            <tr class="category-table__row">
                <!-- thタグはテーブルヘッダーの略。見出し -->
                <th class="category-table__header">category</th>
            </tr>
            <!-- foreachはデータがあるかぎり繰り返し表示する関数 -->
            <!-- $categoriesはcontrollerから渡され、$categoryは１つずつのデータの事です-->
            @foreach ($categories as $category)
            <!-- trはテーブルロウ(行)の略、ここではそのままtable_rowとクラス名にしていますね -->
            <tr class="category-table__row">
                <!-- tdはテーブルデータの事 データといっても何が入っても良いタグ-->
                <td class="category-table__item">
                    <!-- フォーム「データを送信する為の枠組みタグ、このフォームタグの中にボタンタグを入れている -->
                    <form class="update-form" action="/categories/update" method="post">
                        @csrf
                        @method('PATCH')
                        <!-- ボタンタグの命名をしている。Cssを適用できるようにしている -->
                        <div class="update-form__item">
                            <input class="update-form__item-input" type="text" name="name" value="{{$category->name}}">
                            <input type="hidden" name="id" value="{{$category['id']}}">
                        </div>
                        <div class="update-form__button">
                            <!-- ボタンタグ、submitタイプ(送信)として名前を更新としてる -->
                            <button class="update-form__button-submit" type="submit">更新</button>
                        </div>
                    </form>
                </td>
                <!-- 上記更新内容と変わらないtd名、tr内にて書いているので並列になるのかもしれない -->
                <td class="category-table__item">
                    <!-- 上記と同じでデータ送信する為の枠組みタグ -->
                    <form class="delete-form" action="/categories/delete" method="post">
                        @csrf
                        @method('DELETE')
                        <!-- deleteクラス名にて命名しているボタンクラス名スタイルをつけるためと思われる -->
                        <div class="delete-form__button">
                            <input type="hidden" name="id" value="{{$category['id']}}">
                            <!-- ボタンタグtype"submit"で削除ボタンとしている -->
                            <button class="delete-form__button-submit" type="submit">削除</button>
                        </div>
                    </form>
                </td>
            </tr>
            @endforeach
        </table>
    </div>
</div>
@endsection