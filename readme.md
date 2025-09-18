# Observerパターン

あるオブジェクト(Subject)の状態が変化したとき、それを監視している複数のオブジェクト(Observer)に自動で通知を行う仕組みを提供する

## 構成要素

### Subject（被観察者）

- 状態を持ち、状態の変更時、Observerに通知を行う
- インターフェース

### Observer（観察者）

- 状態の変化に応じた処理を実装
- インターフェース

### ConcreteSubject

- 実際のステータスを管理する
- Subjectを実装したクラス

### ConcreteObserver

- 通知を受けて処理を行うクラス
- Observerを実装したクラス
